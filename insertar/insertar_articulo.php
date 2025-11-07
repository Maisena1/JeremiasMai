<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: /login/login.php");
    exit();
}
require_once "../clases/Articulo.php";
if ($_SERVER['REQUEST_METHOD'] === 'POST'){

    $articuloname= $_POST["articuloname"];
    $articulodesciption= $_POST["articulodesciption"];
    $articulocantidad= $_POST["articulocantidad"];
    $articuloprecio= $_POST["articuloprecio"];
    $articulofecha= $_POST["articulofecha"];
    $proveedor_id=$_POST['articuloproveedor'];
    $categoria_id=$_POST['articulocategoria'];
    if (!isset($articuloname) || !isset($articulodesciption) || !isset($articulocantidad) || !isset($articuloprecio) || !isset($articulofecha) || empty($articuloname) || empty($articulodesciption) || empty($articulocantidad) || empty($articuloprecio) || empty($articulofecha)) {
        $_SESSION['form_data'] = $_POST;
        header('Location: /public/mangar.php?error=Todos los campos son obligatorios.');
        die;
    }
    $articulo = new Articulo();
    $lista=$articulo->getAll();
    foreach ($lista as $key) {
        if($key['nombre']===$articuloname){
            if($key['descripcion']===$articulodesciption){
                $_SESSION['form_data'] = $_POST;
                header('Location: /public/mangar.php?error=Articulo que intenta agregar ya existe');
                die;
            }
        }
    };
    $articulo->add($articuloname,$articulodesciption,$articulocantidad,$articuloprecio,$articulofecha,$proveedor_id,$categoria_id);
    unset($_SESSION['form_data']);
    header('Location: /public/mangar.php?pass=Articulo cargado con exito!.');
    die;
}
else{
    echo "Metodo no permitido";
}
?>
<html>
    <a href="../public/mangar.php">Volver</a>
</html> 