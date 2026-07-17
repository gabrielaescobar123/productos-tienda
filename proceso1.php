<?php
require_once("cn.php");

$nombre = $_POST["nombre"];
$precio = $_POST["precio"];
$cantidad = $_POST["cantidad"];
$total = $_POST["total"];
$categoria = $_POST["categoria"];
$descripcion = $_POST["descripcion"];

$total = $precio * $cantidad;

$sql = "INSERT INTO productos (nombre, precio, cantidad, total, categoria, descripcion)
VALUES (`$nombre`, `$precio`, `$cantidad`, `$total`, `$categoria`, `$descripcion`)";

mysqli_query($cn, $sql);


echo "¡producto registrado con exito! <br>";
echo "<a href= "index.html">regresar</a>";
?>