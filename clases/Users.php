<?php
require_once "Database.php";
class Users {
 private $db;
 public function __construct() {
 $this->db = (new Database())->connect();
 }
 public function add($usuario,$nombre,$apellido,$pass) {
 $sql = "INSERT INTO users (usuario,nombre,apellido,pass) VALUES (:usuario,:nombre,:apellido, :pass)";
 $stmt = $this->db->prepare($sql);
 $stmt->execute([':usuario' => $usuario, ':nombre' => $nombre, ':apellido' => $apellido, ':pass' => $pass]);
 }
 public function getAll() {
 $sql = "SELECT * FROM users";
 $stmt = $this->db->query($sql);
 return $stmt->fetchAll(PDO::FETCH_ASSOC);
 }
 public function update($usuario,$nombre,$apellido,$pass) {
 $sql = "UPDATE users SET usuario = :usuario, nombre = :nombre, apellido = :apellido , pass = :pass WHERE id = :id";
 $stmt = $this->db->prepare($sql);
 $stmt->execute([':id' => $id,':usuario' => $usuario,':nombre'=> $nombre,':apellido'=> $apellido, ':pass' => $pass]);
 }
 public function delete($id) {
 $sql = "DELETE FROM users WHERE id = :id";
 $stmt = $this->db->prepare($sql);
 $stmt->execute([':id' => $id]);
 }
}