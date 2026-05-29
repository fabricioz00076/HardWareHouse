<?php
include ("conexion.php");

$precio = $_POST['precio'];
$stock = $_POST ['stock'];
$descripcion = $_POST['descripcion'];
$query = "INSERT INTO productos (precio, stock, descripcion) VALUES ('$precio', '$stock', '$descripcion')";

$envio = $conexion->query($query);

header ("Location:guardarproductosp.php");
?>
