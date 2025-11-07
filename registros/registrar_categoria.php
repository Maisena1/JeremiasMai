<?php
session_start();
if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
} else {
    header("Location: /login/login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro Categoria</title>
    <link rel="stylesheet" href="/public/assets/css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Tektur:wght@400..900&display=swap" rel="stylesheet">
</head>

<body>
    <a class="button" href="/public/mangar.php">Volver</a>
    <form class="form" action="../insertar/insertar_categoria.php" method="POST">
    <label>Nombre de Categoria</label>    
    <input class="input" placeholder="Nombre de Categoria"  required name="nombre" type="text">
        <button class="button" type="submit">Registrar Categoria</button>
        
    </form>
    
</body>

</html>