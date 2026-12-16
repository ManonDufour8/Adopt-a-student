<?php

namespace Models;

use Exception;
use PDO;

class Contract extends Database
{
  private int $contract_id;
  private string $contract_name;

  public function getContractId(): int
  {
    return $this->contract_id;
  }
  public function getContractName(): string
  {
    return $this->contract_name;
  }

  public function setContractName(string $value): void
  {
    if (empty($value)) {
      throw new Exception("Le nom du contrat est requis");
    }
    if (strlen($value) > 30) {
      throw new Exception(
        "Le nom du contrat ne peut pas dépasser 30 caractères",
      );
    }
    $this->contract_name = htmlspecialchars($value);
  }

  public function getAllContracts(): array {
    $queryExecute = $this->db->prepare("SELECT * FROM contract");
    $queryExecute->execute();
    $data = $queryExecute->fetchAll(PDO::FETCH_ASSOC);

    return $data;
  }
  
  public function getContractById(int $contract_id): array {
    $queryExecute = $this->db->prepare("SELECT * FROM contract WHERE `contract_id` = :contract_id");
    $queryExecute->bindValue(':contract_id', $contract_id, PDO::PARAM_INT);
    $queryExecute->execute();
    $data = $queryExecute->fetchAll(PDO::FETCH_ASSOC);

    return $data;
  }
}
