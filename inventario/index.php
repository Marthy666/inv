<?php
include("conexion.php");

$busqueda = "";

if (isset($_GET['buscar'])) {
    $busqueda = $_GET['buscar'];

    $sql = "SELECT * FROM productos 
            WHERE codigo LIKE '%$busqueda%' 
            OR nombre LIKE '%$busqueda%'";
} else {
    $sql = "SELECT * FROM productos";
}

$resultado = $conexion->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Inventario MySQL con PHP</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="contenedor">
    <h1>Inventario de Productos</h1>

    <form class="formulario" action="guardar.php" method="POST">
        <h2>Agregar producto</h2>

        <input type="text" name="codigo" placeholder="Código" required>
        <input type="text" name="nombre" placeholder="Nombre del producto" required>
        <input type="number" name="precio" placeholder="Precio" required>
        <input type="number" name="cantidad" placeholder="Cantidad" required>

        <button type="submit">Guardar producto</button>
    </form>

    <form class="buscador" method="GET" action="index.php">
        <input type="text" name="buscar" placeholder="Buscar por código o nombre" value="<?php echo $busqueda; ?>">
        <button type="submit">Buscar</button>
        <a href="index.php">Limpiar</a>
    </form>

    <h2>Lista de productos</h2>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Código</th>
                <th>Nombre</th>
                <th>Precio</th>
                <th>Cantidad</th>
                <th>Eliminar</th>
            </tr>
        </thead>

        <tbody>
            <?php
            if ($resultado->num_rows > 0) {
                while ($fila = $resultado->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $fila['id'] . "</td>";
                    echo "<td>" . $fila['codigo'] . "</td>";
                    echo "<td>" . $fila['nombre'] . "</td>";
                    echo "<td>$" . number_format($fila['precio'], 0, ',', '.') . "</td>";
                    echo "<td>" . $fila['cantidad'] . "</td>";
                    echo "<td>
                            <a class='btn-eliminar' href='eliminar.php?id=" . $fila['id'] . "' onclick='return confirm(\"¿Eliminar producto?\")'>
                                Eliminar
                            </a>
                          </td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='6'>No hay productos registrados</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

</body>
</html>