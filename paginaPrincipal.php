<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: index.php");
    exit();
}
require_once "Conexion.php";

$usuarios = mysqli_query($conexion, "SELECT * FROM USERS ORDER BY id");
$consolas = mysqli_query($conexion, "SELECT * FROM LISTA ORDER BY id");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel principal</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Materialize CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <style>
        .tabla-contenedor {
            margin-top: 30px;
        }
        .confirmacion {
            margin-top: 5px;
        }
        .fila-editando {
            background-color: #fff8e1;
        }
        .input-table {
            margin: 0;
            height: 2.4rem;
        }
        .input-table input {
            margin: 0;
            height: 2.4rem;
        }
    </style>
</head>
<body class="grey lighten-4">
    <nav class="blue darken-3">
        <div class="nav-wrapper container">
            <a href="#" class="brand-logo">ConsolasDB</a>
            <ul class="right hide-on-med-and-down">
                <li>
                    <span>Hola, <?php echo htmlspecialchars($_SESSION['usuario_nombre']); ?></span>
                </li>
                <li>
                    <a href="session_destroy.php">
                        <i class="material-icons left">exit_to_app</i>
                        Salir
                    </a>
                </li>
            </ul>
        </div>
    </nav>

    <div class="container tabla-contenedor">
        <h5>Usuarios (USERS)</h5>
        <div class="card">
            <div class="card-content">
                <table class="highlight responsive-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Correo</th>
                            <th>Contraseña</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($u = mysqli_fetch_assoc($usuarios)): ?>
                        <tr data-tipo="user" data-estado="vista">
                            <form method="POST" action="logica/ActualizarUser.php">
                                <td class="input-table">
                                    <input type="number" name="id" value="<?php echo htmlspecialchars($u['id']); ?>" readonly>
                                    <input type="hidden" name="id_original" value="<?php echo htmlspecialchars($u['id']); ?>">
                                </td>
                                <td class="input-table">
                                    <input type="text" name="nombre" value="<?php echo htmlspecialchars($u['nombre']); ?>" readonly>
                                </td>
                                <td class="input-table">
                                    <input type="email" name="correo" value="<?php echo htmlspecialchars($u['correo']); ?>" readonly>
                                </td>
                                <td class="input-table">
                                    <input type="text" name="contrasenia" value="<?php echo htmlspecialchars($u['contrasenia']); ?>" readonly>
                                </td>
                                <td>
                                    <button type="button" class="btn-small blue waves-effect" onclick="editarFila(this)">
                                        <i class="material-icons left">edit</i>Editar
                                    </button>
                                    <a href="logica/EliminarUser.php?id=<?php echo urlencode($u['id']); ?>"
                                       class="btn-small red waves-effect"
                                       onclick="return confirm('¿Seguro que deseas eliminar este usuario?');">
                                        <i class="material-icons left">delete</i>Eliminar
                                    </a>
                                    <div class="confirmacion" style="display:none;">
                                        <span>¿Guardar cambios?</span><br>
                                        <button type="submit" class="btn-small green waves-effect">Sí</button>
                                        <button type="button" class="btn-small grey waves-effect"
                                                onclick="cancelarEdicion(this)">No</button>
                                    </div>
                                </td>
                            </form>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <h5>Lista de consolas (LISTA)</h5>
        <div class="card">
            <div class="card-content">
                <table class="highlight responsive-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Marca</th>
                            <th>Modelo</th>
                            <th>Color</th>
                            <th>Fecha lanzamiento</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($c = mysqli_fetch_assoc($consolas)): ?>
                        <tr data-tipo="lista" data-estado="vista">
                            <form method="POST" action="logica/ActualizarLista.php">
                                <td class="input-table">
                                    <input type="number" name="id" value="<?php echo htmlspecialchars($c['id']); ?>" readonly>
                                    <input type="hidden" name="id_original" value="<?php echo htmlspecialchars($c['id']); ?>">
                                </td>
                                <td class="input-table">
                                    <input type="text" name="marca" value="<?php echo htmlspecialchars($c['marca']); ?>" readonly>
                                </td>
                                <td class="input-table">
                                    <input type="text" name="modelo" value="<?php echo htmlspecialchars($c['modelo']); ?>" readonly>
                                </td>
                                <td class="input-table">
                                    <input type="text" name="color" value="<?php echo htmlspecialchars($c['color']); ?>" readonly>
                                </td>
                                <td class="input-table">
                                    <input type="date" name="fecha_lanzamiento" value="<?php echo htmlspecialchars($c['fecha_lanzamiento']); ?>" readonly>
                                </td>
                                <td>
                                    <button type="button" class="btn-small blue waves-effect" onclick="editarFila(this)">
                                        <i class="material-icons left">edit</i>Editar
                                    </button>
                                    <a href="logica/EliminarLista.php?id=<?php echo urlencode($c['id']); ?>"
                                       class="btn-small red waves-effect"
                                       onclick="return confirm('¿Seguro que deseas eliminar esta consola?');">
                                        <i class="material-icons left">delete</i>Eliminar
                                    </a>
                                    <div class="confirmacion" style="display:none;">
                                        <span>¿Guardar cambios?</span><br>
                                        <button type="submit" class="btn-small green waves-effect">Sí</button>
                                        <button type="button" class="btn-small grey waves-effect"
                                                onclick="cancelarEdicion(this)">No</button>
                                    </div>
                                </td>
                            </form>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Materialize JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
    <!-- JS de edición en línea -->
    <script src="js/inline_edit.js"></script>
</body>
</html>
