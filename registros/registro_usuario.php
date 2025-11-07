<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro Manga</title>
    <link rel="stylesheet" href="/public/assets/css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Tektur:wght@400..900&display=swap" rel="stylesheet">
</head>

<body>
    <form class="form" action="../insertar/insertar_usuario.php" method="POST">
        <?php if (isset($_GET['error'])): ?>
            <div class="error-message">
                <?php echo htmlspecialchars($_GET['error']); ?>
            </div>
        <?php endif; ?>
           <?php if (isset($_GET['pass'])): ?>
            <div class="error-message">
                <?php echo htmlspecialchars($_GET['pass']); ?>
            </div>
        <?php endif; ?>
        <label>Usuario</label>
        <input placeholder="Nombre de Usuario"  required name="usuario" type="text">
        <label>Nombre</label>
        <input placeholder="Nombre"  required name="nombre" type="text">
        <label>Apellido</label>
        <input placeholder="Apellido"  required name="apellido" type="text">
        <label>Contraseña</label>
        <input placeholder="Contraseña"  required name="password" type="password">

        <button type="submit">Registro</button>
    </form>
</body>

</html>