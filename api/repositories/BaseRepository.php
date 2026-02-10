<?php
abstract class BaseRepository {
  protected PDO $db;

  public function __construct(PDO $db) {
    $this->db = $db;
  }

  // Método para ejecutar SQL personalizado fácilmente
  protected function query(string $sql, array $params = []) {
    $stmt = $this->db->prepare($sql);
    $stmt->execute($params);
    return $stmt;
  }
}
