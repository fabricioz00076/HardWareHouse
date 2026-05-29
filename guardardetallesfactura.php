<?php
   include("conexion.php");

$id_factura = $_POST['id_factura'];
$id_producto = $_POST['id_producto'];
$cantidad = $_POST['cantidad'];
$precio = $_POST['precio'];

$query = "INSERT INTO detalle_factura (id_factura, id_producto, cantidad, precio) VALUES ('$id_factura', '$id_producto', '$cantidad', '$precio')";

$envio = $conexion->query($query);

header("Location:guardarfacturasp.php");

?>
