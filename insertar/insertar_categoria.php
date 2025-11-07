<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: /login/login.php");
    exit();
}

require_once '../clases/Categoria.php'; 
$categoria = new Categoria();
$categorias=$categoria->getAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'];
    if (!empty($nombre)) {
        foreach ($categorias as $key) {
            if($key['nombre']==$nombre){
                echo 'Categoria ya agregada';
                header("Refresh: 5");
                die;
            }
        }
        $nuevoId = $categoria->add($nombre);
    } else {
        echo "El nombre de la categoría no puede estar vacío.";
    }
} else {
    echo "Método no permitido.";
}

?>
<html>
    <a href="../public/mangar.php">Volver</a>
</html>