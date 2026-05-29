<?php
   include("conexion.php");

$materia = $_POST['materia'];
$fecha = $_POST['fecha'];
$hora = $_POST['hora'];
$tipo = $_POST['tipo'];
$query = "INSERT INTO movimientos_materiaprima (materia, fecha, hora, tipo) VALUES ('$materia', '$fecha', '$hora', '$tipo')";

$envio = $conexion->query($query);

header("Location:guardarmovimientosmateriasp.php");

?>
