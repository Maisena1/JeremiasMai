<?php
require_once 'Database.php';
class Categoria{
 private $db;
 public function __construct() {
 $this->db = (new Database())->connect();
 }

 public function add($nombre) {
 $sql = "INSERT INTO categoria (nombre) VALUES (:nombre)";
 $stmt = $this->db->prepare($sql);
 $stmt->execute([':nombre' => $nombre]);
 }
  public function getAll() {
 $sql = "SELECT * FROM categoria";
 $stmt = $this->db->query($sql);
 return $stmt->fetchAll(PDO::FETCH_ASSOC);
 }
}
?>
