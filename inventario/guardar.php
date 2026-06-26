<?php
include("conexion.php");

$codigo = $_POST['codigo'];
$nombre = $_POST['nombre'];
$precio = $_POST['precio'];
$cantidad = $_POST['cantidad'];

$sql = "INSERT INTO productos (codigo, nombre, precio, cantidad)
        VALUES ('$codigo', '$nombre', '$precio', '$cantidad')";

if ($conexion->query($sql) === TRUE) {
    header("Location: index.php");
} else {
    echo "Error al guardar: " . $conexion->error;
}
?>