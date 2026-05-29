<?php
include ("conexion.php");

$precio = $_POST['precio'];
$stock = $_POST ['stock'];
$descripcion = $_POST['descripcion'];
$id_producto = $_POST['id_producto'];
$query = "INSERT INTO materia_prima (precio, stock, descripcion, id_producto) VALUES ('$precio', '$stock', '$descripcion', '$id_producto')";

$envio = $conexion->query($query);

header ("Location:guardarmateriasp.php");
?>
