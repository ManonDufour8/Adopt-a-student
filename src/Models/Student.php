<?php

namespace Models;

use Exception;
use PDO;

class Student extends Database{
  private int $student_id;
  private string $student_picture;
  private string $full_name;
  private string $resume;
  private string $hook_sentence;
  private string $portfolio_url;
  private string $cv_url;
  private int $specialty_id;
  private int $level_id;
  private int $skill_id;
  private int $contract_id;

  public function getStudentId(): int
  {
    return $this->student_id;
  }
  public function getStudentPicture(): string
  {
    return $this->student_picture;
  }
  public function getFullName(): string
  {
    return $this->full_name;
  }
  public function getResume(): string
  {
    return $this->resume;
  }
  public function getHookSentence(): string
  {
    return $this->hook_sentence;
  }
  public function getPortfolioUrl(): string
  {
    return $this->portfolio_url;
  }
  public function getCvPicture(): string
  {
    return $this->cv_url;
  }
  public function getSpecialtyId(): int
  {
    return $this->specialty_id;
  }
  public function getLevelId(): int
  {
    return $this->level_id;
  }
  public function getSkillId(): int
  {
    return $this->skill_id;
  }
  public function getContractId(): int
  {
    return $this->contract_id;
  }

  public function setFullName(string $value): void
  {
    if (empty($value)) {
      throw new Exception("Le nom complet est requis");
    }
    if (strlen($value) > 100) {
      throw new Exception("Le nom complet ne peut pas dépasser 100 caractères");
    }
    $this->full_name = htmlspecialchars($value);
  }
  public function setStudentPicture(string $value): void
  {
    if (empty($value)) {
      throw new Exception("L'image est requise");
    }
    $this->student_picture = htmlspecialchars($value);
  }
  public function setResume(string $value): void
  {
    if (empty($value)) {
      throw new Exception("Le résumé est requis");
    }
    if (strlen($value) > 500) {
      throw new Exception("Le résumé ne peut pas dépasser 500 caractères");
    }
    $this->resume = htmlspecialchars($value);
  }
  public function setHookSentence(string $value): void
  {
    if (empty($value)) {
      throw new Exception("L'accroche est requise");
    }
    if (strlen($value) > 150) {
      throw new Exception("L'accroche ne peut pas dépasser 150 caractères");
    }
    $this->hook_sentence = htmlspecialchars($value);
  }
  public function setPortfolioUrl(string $value): void
  {
    if (strlen($value) > 250) {
      throw new Exception(
        'L\'URL du portfolio ne peut pas dépasser 250 caractères',
      );
    }
    $this->portfolio_url = htmlspecialchars($value);
  }
  public function setCvPicture(string $value): void
  {
    if (empty($value)) {
      throw new Exception("Le CV est requis");
    }
    $this->cv_url = htmlspecialchars($value);
  }
  public function setSpecialtyId($value): void
  {
    if (empty($value) || (int) $value <= 0) {
      throw new Exception("Veuillez choisir ce que vous cherchez à faire.");
    }
    $this->specialty_id = (int) $value;
  }
  public function setLevelId($value): void
  {
    if (empty($value)) {
      $this->level_id = 0;
      return;
    }
    if ((int) $value <= 0) {
      throw new Exception("Le niveau est invalide.");
    }
    $this->level_id = (int) $value;
  }
  public function setSkillId($value): void
  {
    if (empty($value)) {
      $this->skill_id = 0;
      return;
    }
    if ((int) $value <= 0) {
      throw new Exception("La compétence est invalide.");
    }
    $this->skill_id = (int) $value;
  }
  public function setContractId($value): void
  {
    if (empty($value)) {
      $this->contract_id = 0;
      return;
    }
    if ((int) $value <= 0) {
      throw new Exception("Le contrat est invalide.");
    }
    $this->contract_id = (int) $value;
  }

  public function getById(int $student_id): ?array
  {
    $queryExecute = $this->db->prepare("
      SELECT student.*, level.level_name, specialty.specialty_name, contract.contract_name
      FROM student
      LEFT JOIN level ON student.level_id = level.level_id
      LEFT JOIN specialty ON student.specialty_id = specialty.specialty_id
      LEFT JOIN contract ON student.contract_id = contract.contract_id
      WHERE student.student_id = :student_id
    ");
    $queryExecute->bindParam(":student_id", $student_id, PDO::PARAM_INT);
    $queryExecute->execute();
    $data = $queryExecute->fetch(PDO::FETCH_ASSOC);

    return $data !== false ? $data : null;
  }

  public function getOtherStudents(int $student_id): array
  {
    $queryExecute = $this->db->prepare("
      SELECT student.student_id, student.full_name, student.student_picture, level.level_name, specialty.specialty_name
      FROM student
      LEFT JOIN level ON student.level_id = level.level_id
      LEFT JOIN specialty ON student.specialty_id = specialty.specialty_id
      WHERE student.student_id != :student_id
      ORDER BY RAND()
      LIMIT 2
    ");
    $queryExecute->bindValue(":student_id", $student_id, PDO::PARAM_INT);
    $queryExecute->execute();

    return $queryExecute->fetchAll(PDO::FETCH_ASSOC);
  }

  public function getAllStudents($contract = "", $level = "", $specialty = ""): array
  {
    $sql = "SELECT * FROM student
    INNER JOIN level ON student.level_id = level.level_id
    INNER JOIN specialty ON student.specialty_id = specialty.specialty_id
    INNER JOIN contract ON student.contract_id = contract.contract_id";
    $param = [];
    if (!empty($contract)) {
      $sql .= " AND contract.contract_name = :contract";
      $param[":contract"] = $contract;
    }
    if (!empty($level)) {
      $sql .= " AND level.level_name = :level";
      $param[":level"] = $level;
    }
    if (!empty($specialty)) {
      $sql .= " AND specialty.specialty_name = :specialty";
      $param[":specialty"] = $specialty;
    }
    $queryExecute = $this->db->prepare($sql);
    $queryExecute->execute($param);
    $data = $queryExecute->fetchAll(PDO::FETCH_ASSOC);

    return $data;
  }

  public function getRandomStudent(): ?array{
    $queryExecute = $this->db->prepare("
    SELECT student.*, level.level_name, specialty.specialty_name, contract.contract_name
    FROM student
    LEFT JOIN level ON student.level_id = level.level_id
    LEFT JOIN specialty ON student.specialty_id = specialty.specialty_id
    LEFT JOIN contract ON student.contract_id = contract.contract_id
    ORDER BY RAND()
    LIMIT 1
    ");
    $queryExecute->execute();
    $data = $queryExecute->fetch(PDO::FETCH_ASSOC);

    return $data;
  }
  public function filterStudents(int $specialtyId, int $levelId = 0, int $skillId = 0, int $contractId = 0): array {
    $sql = "
      SELECT DISTINCT
        student.student_id,
        student.full_name,
        student.student_picture,
        student.hook_sentence,
        student.resume,
        student.portfolio_url,
        specialty.specialty_name,
        level.level_name,
        contract.contract_name
      FROM student
      INNER JOIN specialty ON student.specialty_id = specialty.specialty_id
      INNER JOIN level ON student.level_id = level.level_id
      INNER JOIN contract ON student.contract_id = contract.contract_id
      LEFT JOIN student_skill ON student.student_id = student_skill.student_id
      WHERE 1=1
    ";

    $param = [];

    if ($specialtyId > 0) {
      $sql .= " AND student.specialty_id = :specialty_id";
      $param[':specialty_id'] = $specialtyId;
    }

    if ($levelId > 0) {
      $sql .= " AND student.level_id = :level_id";
      $param[':level_id'] = $levelId;
    }

    if ($skillId > 0) {
      $sql .= " AND student_skill.skill_id = :skill_id";
      $param[':skill_id'] = $skillId;
    }

    if ($contractId > 0) {
      $sql .= " AND student.contract_id = :contract_id";
      $param[':contract_id'] = $contractId;
    }

    $sql .= " ORDER BY student.student_id DESC";

    $queryExecute = $this->db->prepare($sql);
    $queryExecute->execute($param);

    return $queryExecute->fetchAll(PDO::FETCH_ASSOC);
  }
}
