<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Manga</title>
    <link rel="stylesheet" href="/public/assets/css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Tektur:wght@400..900&display=swap" rel="stylesheet">
</head>

<body>
    <form class="form" action="../helpers/verificar_login.php" method="POST">
        <div class="contain_img_login">
            <img class="imgportada" src="/public/img/logoCalabozo.png"
                alt="imagen">
        </div>
          <?php if (isset($_GET['error'])): ?>
            <div class="error-message">
                <?php echo htmlspecialchars($_GET['error']); ?>
            </div>
        <?php endif; ?>
        <input class="input" placeholder="Usuario" id="usuario" name="usuario" type="text">
        <input class="input" placeholder="Constraseña" id="password"  name="password" type="password">
        <button class="button" type="submit">Ingresar</button>
        <a class="button" href="/registros/registro_usuario.php">No tengo cuenta - Registrarme</a>
    </form>
</body>

</html>