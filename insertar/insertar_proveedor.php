<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: /login/login.php");
    exit();
}
require_once '../clases/Proveedor.php';
$proveedor = new Proveedor();
$provedores=$proveedor->getAll();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'];
    $contacto=$_POST['contacto'];
    if (!empty($nombre) || !empty($contacto)) {
        foreach ($provedores as $key) {
            if ($key['nombre']==$nombre){
                echo "Proveedor ya registrado";
                header("Refresh: 5");
                die;
            }
        }
        $nuevoId = $proveedor->add($nombre,$contacto);
    } else {
        echo "Uno de los campos no esta completado";
    }
} else {
    echo "Método no permitido.";
}
?>
<html>
    <a href="/public/mangar.php">Volver</a>
</html>