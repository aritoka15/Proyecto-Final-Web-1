<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../index.php");
    exit();
}
require_once "../Conexion.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_original = (int)($_POST['id_original'] ?? 0);
    $id          = (int)($_POST['id'] ?? 0);
    $nombre      = mysqli_real_escape_string($conexion, $_POST['nombre'] ?? '');
    $correo      = mysqli_real_escape_string($conexion, $_POST['correo'] ?? '');
    $contrasenia = mysqli_real_escape_string($conexion, $_POST['contrasenia'] ?? '');

    $sql = "UPDATE USERS
            SET id = $id,
                nombre = '$nombre',
                correo = '$correo',
                contrasenia = '$contrasenia'
            WHERE id = $id_original";

    if (mysqli_query($conexion, $sql)) {
        header("Location: ../paginaPrincipal.php");
        exit();
    } else {
        echo "Error al actualizar usuario: " . mysqli_error($conexion);
    }
} else {
    header("Location: ../paginaPrincipal.php");
    exit();
}
?>
