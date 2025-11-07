<?php
require_once '../clases/Articulo.php';

$articulo = new Articulo();
try {
    $articulos = $articulo->getAll();
    header('Content-Type: application/json');
    echo json_encode($articulos);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
?>