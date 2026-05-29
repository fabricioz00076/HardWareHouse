<?php
   include("conexion.php");

$producto = $_POST['producto'];
$fecha = $_POST['fecha'];
$hora = $_POST['hora'];
$tipo = $_POST['tipo'];
$query = "INSERT INTO movimientos_productos (producto, fecha, hora, tipo) VALUES ('$producto', '$fecha', '$hora', '$tipo')";

$envio = $conexion->query($query);

header("Location:guardarmovimientosproductosp.php");

?>
