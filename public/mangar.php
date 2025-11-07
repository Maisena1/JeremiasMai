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
    <title>Cargador</title>
        <link rel="stylesheet" href="/public/assets/css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Tektur:wght@400..900&display=swap" rel="stylesheet">
</head>
<body>
    <div class="button_content">
        <a class="button" href="list.php">Listar articulos</a>
        <a class="button" href="cerrar_sesion.php">Cerrar Sesion</a>
    </div>
    <form class="form" action="../insertar/insertar_articulo.php" method="POST">
        <div class="error-message">
            <?php if (isset($_GET['error'])): ?>
                <?php echo htmlspecialchars($_GET['error']); ?>
            <?php endif; ?>
        </div>
        <div class="accept-message">
            <?php if (isset($_GET['pass'])): ?>
                <?php echo htmlspecialchars($_GET['pass']); ?>
            <?php endif; ?>
        </div>
        <label class="articuloagregar" for="articuloname">Nombre Articulo</label>
        <input class="input" id="articuloname" placeholder="Nombre de Artículo" required type="text" name="articuloname" value="<?php echo isset($_SESSION['form_data']['articuloname']) ? htmlspecialchars($_SESSION['form_data']['articuloname']) : ''; ?>">
         <select class="input" name="articulocategoria" id="sasdasdsarticulocategoria">Categoria
            <option value="">Seleccion Categoria</option>
            <?php include 'get_categorias.php';?>
         </select>
         <a class="agregar" href="/registros/registrar_categoria.php">Agregar Nueva Categoria</a>
        <label class="articuloagregar" for="articulodesciption" >Descripcion del articulo</label>
        <input class="input" id="articulodesciption" placeholder="Descripción del Artículo" type="text" name="articulodesciption" value="<?php echo isset($_SESSION['form_data']['articulodesciption']) ? htmlspecialchars($_SESSION['form_data']['articulodesciption']) : ''; ?>">
        <select class="input" name="articuloproveedor" id="articuloproveedor">Proveedor
            <option value="">Seleccion Proveedor</option>
            <?php include 'get_proveedores.php';?>
         </select>
         <a class="agregar" href="/registros/registrar_proveedor.php">Agregar Nuevo Proveedor</a>
        <label class="articuloagregar" for="articulocantidad" require >Cantidad</label>
        <input class="input" id="articulocantidad" placeholder="Cantidad" type="number" name="articulocantidad" required value="<?php echo isset($_SESSION['form_data']['articulocantidad']) ? htmlspecialchars($_SESSION['form_data']['articulocantidad']) : ''; ?>">
        <label class="articuloagregar" for="articuloprecio">Precio</label>
        <input class="input" id="articuloprecio" placeholder="Precio" require type="number" name="articuloprecio">
        <label class="articuloagregar" for="articulofecha">Fecha de ingreso</label>
        <input class="input" id="articulofecha" placeholder="Fecha De Ingreso" required type="date" name="articulofecha" value="<?php echo isset($_SESSION['form_data']['articulofecha']) ? htmlspecialchars($_SESSION['form_data']['articulofecha']) : ''; ?>">
        <button class="button" type="submit">Agregar Articulo</button>
    </form>
</body>

</html>