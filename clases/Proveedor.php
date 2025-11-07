<?php
require_once 'Database.php';
class Proveedor {
     private $db;
 public function __construct() {
 $this->db = (new Database())->connect();
 }
 public function add($nombre,$contacto) {
 $sql = "INSERT INTO proveedor (nombre,contacto) VALUES (:nombre,:contacto)";
 $stmt = $this->db->prepare($sql);
 $stmt->execute([':nombre' => $nombre,'contacto'=>$contacto]);
 }
   public function getAll() {
 $sql = "SELECT * FROM proveedor";
 $stmt = $this->db->query($sql);
 return $stmt->fetchAll(PDO::FETCH_ASSOC);
 }
 public function update($id,$contacto) {
 $sql = "UPDATE proveedor SET contacto=:contacto WHERE id = :id";
 $stmt = $this->db->prepare($sql);
 $stmt->execute([':contacto' => $contacto,':id' => $id]);
 }
}
?>