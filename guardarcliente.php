<?php
   include("conexion.php");

$nombre = $_POST['nombre'];
$telefono = $_POST['telefono'];
$correo = $_POST['correo'];
$deudas = $_POST['deudas'];
$query = "INSERT INTO clientes (nombre, telefono, correo, deudas) VALUES ('$nombre', '$telefono', '$correo', '$deudas')";

$envio = $conexion->query($query);

header("Location:guardarclientep.php");

?>
