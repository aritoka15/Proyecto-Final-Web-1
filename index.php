<?php
session_start();
if (isset($_SESSION['usuario_id'])) {
    header("Location: paginaPrincipal.php");
    exit();
}

$mensaje = "";
if (isset($_GET['error']) && $_GET['error'] == "login") {
    $mensaje = "Correo o contraseña incorrectos.";
} elseif (isset($_GET['registro']) && $_GET['registro'] == "ok") {
    $mensaje = "Registro exitoso. Ahora puedes iniciar sesión.";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login Consolas</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Materialize CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
</head>
<body class="grey lighten-4">
    <nav class="blue darken-3">
        <div class="nav-wrapper container">
            <a href="#" class="brand-logo">ConsolasDB</a>
        </div>
    </nav>

    <div class="container" style="margin-top: 50px;">
        <div class="row">
            <div class="col s12 m6 offset-m3">
                <div class="card">
                    <div class="card-content">
                        <span class="card-title center">Iniciar sesión</span>
                        <?php if (!empty($mensaje)): ?>
                            <p class="red-text center"><?php echo htmlspecialchars($mensaje); ?></p>
                        <?php endif; ?>
                        <form action="ValidarLogin.php" method="POST">
                            <div class="input-field">
                                <input type="email" id="correo" name="correo" required>
                                <label for="correo">Correo</label>
                            </div>
                            <div class="input-field">
                                <input type="password" id="contrasenia" name="contrasenia" required>
                                <label for="contrasenia">Contraseña</label>
                            </div>
                            <div class="center" style="margin-top: 20px;">
                                <button type="submit" class="btn waves-effect waves-light blue darken-3">
                                    Entrar
                                    <i class="material-icons right">login</i>
                                </button>
                            </div>
                        </form>
                    </div>
                    <div class="card-action center">
                        <a href="registro.php" class="btn-flat">
                            <i class="material-icons left">person_add</i>
                            Registrar nuevo usuario
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Materialize JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
</body>
</html>
