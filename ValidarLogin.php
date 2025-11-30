<?php
session_start();
require_once "Conexion.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $correo = mysqli_real_escape_string($conexion, $_POST['correo'] ?? '');
    $contrasenia = mysqli_real_escape_string($conexion, $_POST['contrasenia'] ?? '');

    $sql = "SELECT * FROM USERS WHERE correo = '$correo' AND contrasenia = '$contrasenia' LIMIT 1";
    $resultado = mysqli_query($conexion, $sql);

    if ($resultado && mysqli_num_rows($resultado) === 1) {
        $fila = mysqli_fetch_assoc($resultado);
        $_SESSION['usuario_id'] = $fila['id'];
        $_SESSION['usuario_nombre'] = $fila['nombre'];
        $_SESSION['usuario_correo'] = $fila['correo'];

        header("Location: paginaPrincipal.php");
        exit();
    } else {
        header("Location: index.php?error=login");
        exit();
    }
} else {
    header("Location: index.php");
    exit();
}
?>
