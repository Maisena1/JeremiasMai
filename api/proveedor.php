<?php
header("Content-Type: application/json");
require_once "../clases/Proveedor.php";

$proveedor = new Proveedor();

switch ($_SERVER['REQUEST_METHOD']) {
    case 'PUT':
    $data = json_decode(file_get_contents("php://input"), true);

    if (isset($data['contacto'])) {
        $proveedor = new Proveedor();
        $proveedor->update($data['id'], $data['contacto']);
        http_response_code(204);
    } else {
        http_response_code(400);
        echo json_encode(['error' => 'Datos incompletos. Se requieren nombre y contacto.']);
    }
    break;
}
?>