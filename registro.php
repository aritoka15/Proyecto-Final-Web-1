<?php
session_start();
if (isset($_SESSION['usuario_id'])) {
    header("Location: paginaPrincipal.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de usuario</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Materialize CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
</head>
<body class="grey lighten-4">
    <nav class="blue darken-3">
        <div class="nav-wrapper container">
            <a href="index.php" class="brand-logo">ConsolasDB</a>
            <ul class="right">
                <li>
                    <a href="index.php">
                        <i class="material-icons left">arrow_back</i>
                        Volver
                    </a>
                </li>
            </ul>
        </div>
    </nav>

    <div class="container" style="margin-top: 50px;">
        <div class="row">
            <div class="col s12 m6 offset-m3">
                <div class="card">
                    <div class="card-content">
                        <span class="card-title center">Registrar nuevo usuario</span>
                        <form action="logica/RegistrarUsuario.php" method="POST">
                            <div class="input-field">
                                <input type="text" id="nombre" name="nombre" required>
                                <label for="nombre">Nombre</label>
                            </div>
                            <div class="input-field">
                                <input type="email" id="correo" name="correo" required>
                                <label for="correo">Correo</label>
                            </div>
                            <div class="input-field">
                                <input type="password" id="contrasenia" name="contrasenia" required>
                                <label for="contrasenia">Contraseña</label>
                            </div>
                            <div class="center" style="margin-top: 20px;">
                                <button type="submit" class="btn waves-effect waves-light green">
                                    Registrar
                                    <i class="material-icons right">check</i>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Materialize JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
</body>
</html>
