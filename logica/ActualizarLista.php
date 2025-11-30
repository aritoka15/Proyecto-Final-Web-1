<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../index.php");
    exit();
}
require_once "../Conexion.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_original       = (int)($_POST['id_original'] ?? 0);
    $id                = (int)($_POST['id'] ?? 0);
    $marca             = mysqli_real_escape_string($conexion, $_POST['marca'] ?? '');
    $modelo            = mysqli_real_escape_string($conexion, $_POST['modelo'] ?? '');
    $color             = mysqli_real_escape_string($conexion, $_POST['color'] ?? '');
    $fecha_lanzamiento = mysqli_real_escape_string($conexion, $_POST['fecha_lanzamiento'] ?? '');

    $sql = "UPDATE LISTA
            SET id = $id,
                marca = '$marca',
                modelo = '$modelo',
                color = '$color',
                fecha_lanzamiento = '$fecha_lanzamiento'
            WHERE id = $id_original";

    if (mysqli_query($conexion, $sql)) {
        header("Location: ../paginaPrincipal.php");
        exit();
    } else {
        echo "Error al actualizar consola: " . mysqli_error($conexion);
    }
} else {
    header("Location: ../paginaPrincipal.php");
    exit();
}
?>
