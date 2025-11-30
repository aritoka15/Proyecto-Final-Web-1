<?php
session_start();
require_once "../Conexion.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = mysqli_real_escape_string($conexion, $_POST['nombre'] ?? '');
    $correo = mysqli_real_escape_string($conexion, $_POST['correo'] ?? '');
    $contrasenia = mysqli_real_escape_string($conexion, $_POST['contrasenia'] ?? '');

    // Obtener siguiente id manualmente (porque no usamos AUTO_INCREMENT ni PRIMARY KEY)
    $res = mysqli_query($conexion, "SELECT IFNULL(MAX(id), 0) + 1 AS next_id FROM USERS");
    $row = mysqli_fetch_assoc($res);
    $nuevo_id = $row['next_id'] ?? 1;

    $sql = "INSERT INTO USERS (id, nombre, correo, contrasenia)
            VALUES ($nuevo_id, '$nombre', '$correo', '$contrasenia')";

    if (mysqli_query($conexion, $sql)) {
        header("Location: ../index.php?registro=ok");
        exit();
    } else {
        echo "Error al registrar: " . mysqli_error($conexion);
    }
} else {
    header("Location: ../index.php");
    exit();
}
?>
