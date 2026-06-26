<?php
$host = "inventario.mysql.database.azure.com";
$user = "marthyna";
$password = "Inacap2026";
$database = "inventario_db";

$conexion = new mysqli($host, $user, $password, $database);

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

$conexion->set_charset("utf8");
?>