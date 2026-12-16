<?php

namespace Models;

use Exception;
use PDO;

class Skill extends Database{
  private int $skill_id;
  private string $skill_name;

  public function getSkillId(): int{return $this->skill_id;}
  public function getSkillName(): string{return $this->skill_name;}

  public function setSkillName(string $value): void{
    if (empty($value)) {
      throw new Exception("La compétence est requise");
    }
    if (strlen($value) > 50) {
      throw new Exception(
        "La compétence ne peut pas dépasser 50 caractères",
      );
    }
    $this->skill_name = htmlspecialchars($value);
  }

  public function getSkillsByStudentId(int $studentId): array {
    $queryExecute = $this->db->prepare("SELECT sk.skill_id, sk.skill_name FROM student st INNER JOIN skill sk ON st.skill_id = sk.skill_id WHERE st.student_id = :student_id LIMIT 1");
    $queryExecute->bindValue(':student_id', $studentId, PDO::PARAM_INT);
    $queryExecute->execute();
    $data = $queryExecute->fetchAll(PDO::FETCH_ASSOC);

    return $data;
  }

  public function getAllSkills(): array {
    $queryExecute = $this->db->prepare("SELECT * FROM skill");
    $queryExecute->execute();
    $data = $queryExecute->fetchAll(PDO::FETCH_ASSOC);

    return $data;
  }
}
