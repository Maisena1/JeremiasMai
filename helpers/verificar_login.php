<?php
require_once "../clases/Users.php";
session_start();
$usuario= $_POST['usuario'];
$pass= $_POST['password'];
var_dump($usuario);
if (!isset($usuario) || !isset($pass) || $pass === '' || $usuario === '') {
    header('Location: /login/login.php?error=Usuario o contraseña vacios');
    die;
}
$lista= new Users();
$listadeusuarios=$lista->getAll();
foreach ($listadeusuarios as $key) {
    if($usuario===$key['usuario']){
        if(password_verify($pass,$key['pass'])){
             $_SESSION['user_id'] = $key['id'];
             header('Location: /public/list.php');
        die;
        }
        header('Location: /login/login.php?error=Usuario o contraseña incorrectos');
    die;
    }
}
header('Location:/login/login.php?error=Usuario no existe');
 die;
?>