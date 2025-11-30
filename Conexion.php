<?php
// Archivo de conexión a la base de datos
// local
// $host = "localhost";
// $user = "root";
// $pass = "bwh890023";
// $db   = "ConsolasDB";

// conexion hosting
$host = "sql308.infinityfree.com";
$user = "if0_40558418";
$pass = "P2W6cMbD67g";
$db   = "if0_40558418_ConsolasDB";

$conexion = mysqli_connect($host, $user, $pass, $db);

if (!$conexion) {
    die("Error de conexion: " . mysqli_connect_error());
}

mysqli_set_charset($conexion, "utf8mb4");
?>
