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
    <title>Lista Proveedores</title>
    <link rel="stylesheet" href="/public/assets/css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Tektur:wght@400..900&display=swap" rel="stylesheet">
</head>
<body>
     <a class="button" href="cerrar_sesion.php">Cerrar Sesion</a>
     <a class="button" href="list.php">Volver a Articulos</a>
     <div class="lineas">
        <p class = "lineas__lista">ID</p>
        <p class = "lineas__lista">Nombre</p>
        <p class = "lineas__lista">Contacto</p>
        <p class = "lineas__lista">Editar</p>
     </div>
     <div class="proveedores_lista"></div>
        <script src="assets/js/proveedores.js"></script>
</body>
</html>
<?php
?>