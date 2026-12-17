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
    $queryExecute = $this->db->prepare("
      SELECT skill.skill_id, skill.skill_name
      FROM student_skill
      INNER JOIN skill ON student_skill.skill_id = skill.skill_id
      WHERE student_skill.student_id = :student_id
    ");
    $queryExecute->bindValue(':student_id', $studentId, PDO::PARAM_INT);
    $queryExecute->execute();
    $data = $queryExecute->fetchAll(PDO::FETCH_ASSOC);
  
    return $data;
  }
  
  public function getSkillsByProjectId(int $projectId): array {
    $queryExecute = $this->db->prepare("
      SELECT skill.skill_id, skill.skill_name
      FROM project_skill
      INNER JOIN skill ON project_skill.skill_id = skill.skill_id
      WHERE project_skill.project_id = :project_id
    ");
    $queryExecute->bindValue(':project_id', $projectId, PDO::PARAM_INT);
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
