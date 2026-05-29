<?php
   include("conexion.php");

$cliente = $_POST['cliente'];
$direccion = $_POST['direccion'];
$fecha = $_POST['fecha'];
$codigo_postal = $_POST['codigo_postal'];
$estado = $_POST['estado'];
$query = "INSERT INTO pedidos (cliente, direccion, fecha, codigo_postal, estado) VALUES ('$cliente', '$direccion', '$fecha', '$codigo_postal', '$estado')";

$envio = $conexion->query($query);

header("Location:guardarpedidosp.php");

?>
