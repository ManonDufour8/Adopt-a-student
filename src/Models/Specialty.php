<?php

namespace Models;

use Exception;
use PDO;

class Specialty extends Database
{
  private int $specialty_id;
  private string $specialty_name;

  public function getSpecialtyId(): int
  {
    return $this->specialty_id;
  }
  public function getSpecialtyName(): string
  {
    return $this->specialty_name;
  }

  public function setSpecialtyName(string $value): void
  {
    if (empty($value)) {
      throw new Exception("La spécialité est requise");
    }
    if (strlen($value) > 50) {
      throw new Exception(
        "La spécialité ne peut pas dépasser 50 caractères",
      );
    }
    $this->specialty_name = htmlspecialchars($value);
  }

  public function getAllSpecialties(): array {
    $queryExecute = $this->db->prepare("SELECT * FROM specialty");
    $queryExecute->execute();
    $data = $queryExecute->fetchAll(PDO::FETCH_ASSOC);

    return $data;
  }
  
  public function getSpecialtyById(int $specialty_id): array {
    $queryExecute = $this->db->prepare("SELECT * FROM specialty WHERE `specialty_id` = :specialty_id");
    $queryExecute->bindValue(':specialty_id', $specialty_id, PDO::PARAM_INT);
    $queryExecute->execute();
    $data = $queryExecute->fetchAll(PDO::FETCH_ASSOC);

    return $data;
  }
}
