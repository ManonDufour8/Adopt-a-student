<?php

namespace Models;

use Exception;
use PDO;

class Level extends Database{
  private int $level_id;
  private string $level_name;

  public function getLevelId(): int{return $this->level_id;}
  public function getLevelName(): string{return $this->level_name;}

  public function setLevelName(string $value): void{
    if (empty($value)) {
      throw new Exception("Le niveau est requis");
    }
    if (strlen($value) > 50) {
      throw new Exception(
        "Le niveau ne peut pas dépasser 50 caractères",
      );
    }
    $this->level_name = htmlspecialchars($value);
  }

  public function getAllLevels(): array {
    $queryExecute = $this->db->prepare("SELECT * FROM level");
    $queryExecute->execute();
    $data = $queryExecute->fetchAll(PDO::FETCH_ASSOC);

    return $data;
  }
}
