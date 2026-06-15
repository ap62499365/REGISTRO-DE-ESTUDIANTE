<?php
$server = "localhost";
$usuarioServer = "root";
$claveServer = "";
$bd = "qbquinto";

$connection = mysqli_connect($server, $usuarioServer, $claveServer, $bd);

if (!$connection) {
    die("Error al conectar con la base de datos: " . mysqli_connect_error());
}

mysqli_set_charset($connection, "utf8");
?>