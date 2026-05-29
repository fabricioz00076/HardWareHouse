<?php
include("conexion.php");

$nro_orden = $_REQUEST['nro_orden'];
$cliente = $_POST['cliente'];
$direccion = $_POST['direccion'];
$fecha = $_POST['fecha'];
$codigo_postal = $_POST['codigo_postal'];
$estado = $_POST['estado'];

$query = "UPDATE pedidos SET cliente='$cliente', direccion='$direccion', fecha='$fecha', codigo_postal='$codigo_postal', estado= '$estado' WHERE nro_orden='$nro_orden'";
$envio = $conexion->query($query);

header("Location:listapedidosp.php") ?>
