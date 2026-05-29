<?php
include("conexion.php");

$id = $_REQUEST['id'];
$nombre = $_POST['nombre'];
$telefono = $_POST['telefono'];
$correo = $_POST['correo'];
$deudas = $_POST['deudas'];

$query = "UPDATE clientes SET nombre='$nombre', telefono='$telefono', correo='$correo', deudas='$deudas' WHERE id='$id'";
$envio = $conexion->query($query);

header("Location:listaclientesp.php")
?>
