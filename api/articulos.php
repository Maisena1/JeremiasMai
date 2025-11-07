<?php
header("Content-Type: application/json");
require_once "../clases/Articulo.php";

$articulo = new Articulo();

switch ($_SERVER['REQUEST_METHOD']) {

    case 'DELETE':
         $data = json_decode(file_get_contents("php://input"), true);
    if (isset($data)) { 
        $id = $data['id'];
        $articulo = new Articulo();
        $articulo->delete($id);
        http_response_code(200);
    } else {
        http_response_code(400);
        echo json_encode(['error' => 'ID no proporcionado']);
    }
    break;

    case 'PUT':
    $data = json_decode(file_get_contents("php://input"), true);

    if (isset($data['cantidad']) && isset($data['precio'])) {
        $articulo = new Articulo();
        $articulo->update($data['id'], $data['cantidad'], $data['precio']);
        http_response_code(204);
    } else {
        http_response_code(400);
        echo json_encode(['error' => 'Datos incompletos. Se requieren cantidad y precio.']);
    }
    break;
    case 'POST':
        $data = json_decode(file_get_contents("php://input"), true);

        if (isset($data['id']) && isset($data['cantidad'])) {
            $articulo = new Articulo();
            $articulo->incrementarCantidad($data['id'], $data['cantidad']);
            http_response_code(204);
        } else {
            http_response_code(400);
            echo json_encode(['error' => 'Datos incompletos. Se requieren ID y cantidad.']);
        }
        break;
}
?>