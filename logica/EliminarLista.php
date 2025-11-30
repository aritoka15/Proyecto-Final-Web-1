<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../index.php");
    exit();
}
require_once "../Conexion.php";

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $sql = "DELETE FROM LISTA WHERE id = $id";

    if (mysqli_query($conexion, $sql)) {
        header("Location: ../paginaPrincipal.php");
        exit();
    } else {
        echo "Error al eliminar consola: " . mysqli_error($conexion);
    }
} else {
    header("Location: ../paginaPrincipal.php");
    exit();
}
?>
