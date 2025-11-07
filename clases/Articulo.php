<?php
require_once "Database.php";
class Articulo {
 private $db;
 public function __construct() {
 $this->db = (new Database())->connect();
 }
 public function add($articuloname, $articulodesciption,$articulocantidad,$articuloprecio,$articulofecha,$proveedor_id,$categoria_id) {
 $sql = "INSERT INTO articulo (nombre, descripcion,cantidad,precio,fecha_ingreso,proveedor_id,categoria_id) VALUES (:articuloname, :articulodesciption,:articulocantidad,:articuloprecio,:articulofecha,:proveedor_id,:categoria_id)";
 $stmt = $this->db->prepare($sql);
 $stmt->execute([':articuloname' => $articuloname,
  ':articulodesciption' => $articulodesciption,
  ':articulocantidad' => $articulocantidad,
  ':articuloprecio' => $articuloprecio,
  ':articulofecha' => $articulofecha,
 ':proveedor_id'=> $proveedor_id,
  ':categoria_id'=> $categoria_id]);
 }
 public function getAll() {
 $sql = "SELECT * FROM articulo";
 $stmt = $this->db->query($sql);
 return $stmt->fetchAll(PDO::FETCH_ASSOC);
 }
 public function update($id,$cantidad,$precio) {
 $sql = "UPDATE articulo SET cantidad=:cantidad,precio = :precio WHERE id = :id";
 $stmt = $this->db->prepare($sql);
 $stmt->execute([':cantidad' => $cantidad, ':precio' => $precio,':id' => $id]);
 }
 public function delete($id) {
 $sql = "DELETE FROM articulo WHERE id = :id";
 $stmt = $this->db->prepare($sql);
 $stmt->bindParam(':id', $id, PDO::PARAM_INT);
 $stmt->execute([':id' => $id]);
 }
 public function incrementarCantidad($id, $cantidad) {
    $sql = "SELECT cantidad FROM articulo WHERE id = :id";
    $stmt = $this->db->prepare($sql);
    $stmt->execute([':id' => $id]);
    
    if ($stmt->rowCount() > 0) {
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        $nuevaCantidad = $row['cantidad'] + $cantidad;
        $sql_update = "UPDATE articulo SET cantidad = :cantidad WHERE id = :id";
        $stmt_update = $this->db->prepare($sql_update);
        $stmt_update->execute([':cantidad' => $nuevaCantidad, ':id' => $id]);
    } else {
        throw new Exception("Artículo no encontrado.");
    }
}
}