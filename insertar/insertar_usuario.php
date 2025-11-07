<?php
require_once "../clases/Users.php";
if ($_SERVER['REQUEST_METHOD'] === 'POST'){
$usuario= $_POST["usuario"];
$pass= $_POST["password"];
$nombre=$_POST["nombre"];
$apellido=$_POST["apellido"];
if (!isset($usuario) || !isset($pass) || $pass==='' || $usuario===''){
header('Location: /registros/registro_usuario.php?error=Todos los campos son obligatorios.');
die;

}
$usuarios = new users();
$lista= $usuarios->getAll();
foreach ($lista as $key) {
   if($key['usuario'] === $usuario){
    header('Location: /registros/registro_usuario.php?error=Usuario ya existente.');
    die;
   }
}
$pass= password_hash($_POST["password"],PASSWORD_DEFAULT);
$usuarios->add($usuario,$nombre,$apellido,$pass);
header('Location: /registros/registro_usuario.php?pass=Usuario creado con exito.');
die;
}
else{
    "Metodo no permitido";
}
?>
<html>
    <a href="/login/login.php">Volver</a>
</html>