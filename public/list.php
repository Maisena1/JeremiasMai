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
    <title>Lista de articulos</title>
    <link rel="stylesheet" href="/public/assets/css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Tektur:wght@400..900&display=swap" rel="stylesheet">
</head>
<body>
    <input class="buscador" type="text" id="buscador" placeholder="Buscar artículos...">
    <div class="content_button">
        <a class="button" href="mangar.php">Agregar Articulo</a>
        <a class="button" href="list_proveedores.php">Listar proveedores</a>
        <div class="contentFilter">
            <div class="filterProv">
                <label for="articuloproveedor">Filtrar por Proveedor:</label>
                <select id="articuloproveedor">
                    <option value="">Selecciona un proveedor</option>
                    <?php include 'get_proveedores.php'; ?>
                </select>
            </div>
            <div class="filtercat">
                <label for="articulocategoria">Filtrar por categoria:</label>
                <select name="articulocategoria" id="articulocategoria">Categoria
                    <option value="">Seleccion Categoria</option>
                    <?php include 'get_categorias.php';?>
                </select>
            </div>
        </div>      
    </select>
        <a class="button" href="cerrar_sesion.php">Cerrar Sesion</a>
    </div>
    
       <div class="lineas">
        <p class = "lineas__lista">ID</p>
        <p class = "lineas__lista">Articulo</p>
        <p class = "lineas__lista">Descripcion</p>
        <p class = "lineas__lista">Cantidad</p>
        <p class = "lineas__lista">Precio</p>
        <p class = "lineas__lista">Fecha</p>
        <p class = "lineas__lista">Agregar</p>
        <p class = "lineas__lista">Eliminar</p>
        <p class = "lineas__lista">Editar</p>
    </div>
    <div class="articulos_lista"></div>
        <script src="assets/js/articulos.js"></script>
</body>
</html>