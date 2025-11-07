<?php
require_once '../clases/Proveedor.php';

$proveedor = new Proveedor();
$outputFormat = isset($_GET['format']) ? $_GET['format'] : 'select';

try {
    $proveedores = $proveedor->getAll();
    
    if ($outputFormat === 'json') {
        $resultado = [];
        foreach ($proveedores as $prov) {
            $resultado[] = [
                'id' => $prov['id'],
                'nombre' => htmlspecialchars($prov['nombre']),
                'contacto' => htmlspecialchars($prov['contacto'])
            ];
        }
        header('Content-Type: application/json');
        echo json_encode($resultado);
    } else {
        foreach ($proveedores as $prov) {
            echo '<option value="' . htmlspecialchars($prov['id']) . '">' . htmlspecialchars($prov['nombre']) . '</option>';
        }
    }
} catch (Exception $e) {
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Error al cargar proveedores']);
}
?>