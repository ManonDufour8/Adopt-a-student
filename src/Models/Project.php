<?php

namespace Models;

use Exception;
use PDO;

class Project extends Database
{
  private int $project_id;
  private string $project_picture;
  private string $title;
  private string $creation_date;
  private string $publication_date;
  private string $description;
  private string $project_url;
  private string $github_url;
  private int $skill_id;
  private int $specialty_id;
  private int $student_id;

  public function getProjectId(): int{return $this->project_id;}
  public function getProjectPicture(): string{return $this->project_picture;}
  public function getTitle(): string{return $this->title;}
  public function getCreationDate(): string{return $this->creation_date;}
  public function getPublicationDate(): string{return $this->publication_date;}
  public function getDescription(): string{return $this->description;}
  public function getProjectUrl(): string{return $this->project_url;}
  public function getGithubUrl(): string{return $this->github_url;}
  public function getSkillId(): string{return $this->skill_id;}
  public function getSpecialtyId(): string{return $this->specialty_id;}
  public function getStudentId(): int{return $this->student_id;}

  public function setProjectPicture(string $value): void{
    if (empty($value)) {
      throw new Exception("L'image du projet est requise");
    }
    $this->project_picture = htmlspecialchars($value);
  }
  public function setTitle(string $value): void{
    if (empty($value)) {
      throw new Exception("Le titre est requis");
    }
    if (strlen($value) > 50) {
      throw new Exception(
        "Le titre ne peut pas dépasser 50 caractères",
      );
    }
    $this->title = htmlspecialchars($value);
  }
  public function setCreationDate(string $value): void{
    if (empty($value)) {
      throw new Exception("La date de création est requise");
    }
    $this->creation_date = htmlspecialchars($value);
  }
  public function setDescription(string $value): void{
    if (empty($value)) {
      throw new Exception("La description est requise");
    }
    $this->description = htmlspecialchars($value);
  }
  public function setProjectUrl(string $value): void{
    if (strlen($value) > 250) {
      throw new Exception(
        'L\'URL du projet ne peut pas dépasser 250 caractères',
      );
    }
    $this->project_url = htmlspecialchars($value);
  }
  public function setGithubUrl(string $value): void{
    if (strlen($value) > 250) {
      throw new Exception(
        'L\'URL de Github ne peut pas dépasser 250 caractères',
      );
    }
    $this->github_url = htmlspecialchars($value);
  }

  public function getAllProjects($specialty = ""): array {
    $sql = "SELECT * FROM project INNER JOIN specialty ON project.specialty_id = specialty.specialty_id";
    $param = [];
    if (!empty($specialty)) {
      $sql .= " AND specialty.specialty_name = :specialty";

      $param[":specialty"] = $specialty;
    }
    $queryExecute = $this->db->prepare($sql);
    $queryExecute->execute($param);
    $data = $queryExecute->fetchAll(PDO::FETCH_ASSOC);

    return $data;
  }

  public function getByStudentId(int $student_id): ?array {
    $queryExecute = $this->db->prepare("
      SELECT project.*, specialty.specialty_name
      FROM project
      LEFT JOIN specialty ON project.specialty_id = specialty.specialty_id
      WHERE project.student_id = :student_id
    ");
    $queryExecute->bindValue(':student_id', $student_id, PDO::PARAM_INT);
    $queryExecute->execute();
    $data = $queryExecute->fetchAll(PDO::FETCH_ASSOC);

    return $data ?: null;
  }

  public function getOtherProjects(int $student_id): array {
    $queryExecute = $this->db->prepare("
      SELECT project.*, specialty.specialty_name
      FROM project
      LEFT JOIN specialty ON project.specialty_id = specialty.specialty_id
      WHERE project.student_id != :student_id
      ORDER BY RAND()
      LIMIT 2
    ");
    $queryExecute->bindValue(':student_id', $student_id, PDO::PARAM_INT);
    $queryExecute->execute();

    return $queryExecute->fetchAll(PDO::FETCH_ASSOC);
  }
}
