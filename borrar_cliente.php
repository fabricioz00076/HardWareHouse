<?php
    include("conexion.php");

    $id = $_REQUEST['id'];


    $query = "DELETE FROM clientes WHERE id='$id'";
    $envio = $conexion->query($query);

    header("Location:listaclientesp.php");


?>
