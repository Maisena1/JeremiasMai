<?php
require_once '../clases/Categoria.php';

$categoria = new Categoria();
try {
    $categorias = $categoria->getAll();
    foreach ($categorias as $cate) {
        echo '<option value="' . htmlspecialchars($cate['id']) . '">' . htmlspecialchars($cate['nombre']) . '</option>';
    }
} catch (Exception $e) {
    echo '<option value="">Error al cargar proveedores</option>';
}
?>