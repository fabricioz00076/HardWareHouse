<?php
    include("conexion.php");

    $nro_orden= $_REQUEST['nro_orden'];


    $query = "DELETE FROM pedidos WHERE nro_orden='$nro_orden'";
    $envio = $conexion->query($query);

    header("Location:listapedidosp.php");


?>
