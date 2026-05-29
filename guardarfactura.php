<?php
   include("conexion.php");

$id_cliente = $_POST['id_cliente'];
$fecha = $_POST['fecha'];
$id_pedido = $_POST['id_pedido'];
$query = "INSERT INTO factura (id_cliente, fecha, id_pedido) VALUES ('$id_cliente', '$fecha', '$id_pedido')";

$envio = $conexion->query($query);

header("Location:guardarfacturasp.php");

?>
