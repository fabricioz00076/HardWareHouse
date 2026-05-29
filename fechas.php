<?php

include('conexion.php');

$fecha_inicio = $_POST['fecha_inicio'];
$fecha_final  = $_POST['fecha_final'];

$facturaLista = $conexion->query("SELECT * FROM factura WHERE fecha BETWEEN '{$fecha_inicio}' AND '{$fecha_final}'");


echo '<table style="width:100%">
  <thead class="bg-primary">
    <th>Nombre</th>
    <th>Grupo</th>
    <th>Carrera</th>
    <th>Fecha Ingreso</th>
  </th>
  </thead>
  <tbody>';

while($factura = $facturaLista->fetch(PDO::FETCH_ASSOC))
{
	echo '<tr>
			<td>'.$factura['id_factura'].'</td>
			<td>'.$factura['id_cliente'].'</td>
			<td>'.$factura['fecha'].'</td>
			<td>'.$factura['id_pedido'].'</td>
		</tr>';

}

echo '</tbody> </table>';

?>
