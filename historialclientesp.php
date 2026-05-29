<?php
   include("conexion.php");
?>
<?php
$id = $_REQUEST['id'] ??"";
$query = "SELECT * FROM clientes WHERE id='$id'";
$envio = $conexion->query($query);
$row=$envio->fetch_assoc();
$query2 = "SELECT * FROM factura WHERE id_cliente='$id'";
$envio2 = $conexion->query($query2);
$row2=$envio2->fetch_assoc();
if(isset($row['id'])){
  $oldstatus = $row['id'];
} ?>
<!DOCTYPE html>
<html>
<head>
  <title>Inicio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
    <link rel="stylesheet" href="css/estilos.css" type"text/css"
 </head>
 <body>
   <?php
      include("conexion.php");
   ?>
   <!DOCTYPE html>
   <html>
   <head>
     <title>Inicio</title>
       <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
       <link rel="stylesheet" href="css/estilos.css" type"text/css"
    </head>
    <body>
      <nav class="navbar navbar-expand-lg navbar-light bg-transparent">
     <div class="container-fluid">
       <a class="navbar-brand" href="#" style="color:#8cf2ff">Menu</a>
       <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
         <span class="navbar-toggler-icon"></span>
       </button>
       <div class="collapse navbar-collapse" id="navbarSupportedContent">
         <ul class="navbar-nav me-auto mb-2 mb-lg-0">
           <li class="nav-item">
             <a class="nav-link active" aria-current="page" href="index.php" style="color:#8cf2ff">Inicio</a>
           </li>
           <li class="nav-item dropdown">
             <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false" style="color:#8cf2ff">
               Ingresar
             </a>
             <ul class="dropdown-menu bg-transparent" aria-labelledby="navbarDropdown">
               <li><a class="dropdown-item" href="guardarclientep.php" style="color:#8cf2ff">Ingresar cliente</a></li>
               <li><a class="dropdown-item" href="guardarproductosp.php" style="color:#8cf2ff">Ingresar producto </a></li>
               <li><a class="dropdown-item" href="guardarmateriasp.php" style="color:#8cf2ff">Ingresar materia prima</a></li>
               <li><a class="dropdown-item" href="guardarpedidosp.php" style="color:#8cf2ff">Ingresar pedido</a></li>
               <li><a class="dropdown-item" href="guardarfacturasp.php" style="color:#8cf2ff">Ingresar factura</a></li>
             </ul>
           </li>
           <li class="nav-item dropdown">
             <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false" style="color:#8cf2ff">
               Listas
             </a>
             <ul class="dropdown-menu bg-transparent" aria-labelledby="navbarDropdown">
               <li><a class="dropdown-item" href="listaclientesp.php" style="color:#8cf2ff">Lista de clientes</a></li>
               <li><a class="dropdown-item" href="listaproductosp.php" style="color:#8cf2ff">Lista de productos</a></li>
               <li><a class="dropdown-item" href="listamateriasp.php" style="color:#8cf2ff">Lista de materia prima</a></li>
               <li><a class="dropdown-item" href="listapedidosp.php" style="color:#8cf2ff">Lista de pedidos</a></li>
               <li><a class="dropdown-item" href="listafacturasp.php" style="color:#8cf2ff">Lista de facturas</a></li>
             </li>
           </ul>
             <li class="nav-item dropdown">
               <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false" style="color:#8cf2ff">
                 Informes
               </a>
               <ul class="dropdown-menu bg-transparent" aria-labelledby="navbarDropdown">
                 <li><a class="dropdown-item" href="pedidosrealizadosp.php" style="color:#8cf2ff">Pedidos Realizados</a></li>
                 <li><a class="dropdown-item" href="pedidosenprocesop.php" style="color:#8cf2ff">Pedidos En proceso</a></li>
                 <li><a class="dropdown-item" href="pedidoscanceladosp.php" style="color:#8cf2ff">Pedidos Cancelados</a></li>
                 <li><a class="dropdown-item" href="ventasp.php" style="color:#8cf2ff">Ventas</a></li>
               </li>
             </ul>
             <li class="nav-item dropdown">
               <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false" style="color:#8cf2ff">
                 Movimientos
               </a>
               <ul class="dropdown-menu bg-transparent" aria-labelledby="navbarDropdown">
                 <li><a class="dropdown-item" href="guardarmovimientosproductosp.php" style="color:#8cf2ff">Ingresar movimiento de productos</a></li>
               </li><a class="dropdown-item" href="guardarmovimientosmateriasp.php" style ="color:#8cf2ff">Ingresar movimiento de materias</a></li>
             </li><a class="dropdown-item" href="listamovimientosproductosp.php" style="color:#8cf2ff">Lista de movimientos de productos</a></li>
           </li><a class="dropdown-item" href="listamovimientosmateriasp.php" style="color:#8cf2ff">Lista de movimientos de materias primas</a></li>
         </ul>
       </div>
     </div>
   </nav>
<br/>

<div class="card-header" style="width:30%;margin-left:35%;margin-top:0%">
<ul class="list-group list-group-flush-ttra-header">
 <li class="list-group-item-header" style="font-size:25px; color:black">Nombre: <?php echo $row['nombre'];?></li>
 <li class="list-group-item-header" style="font-size:25px; color:black">Teléfono: <?php echo $row['telefono'];?></li>
 <li class="list-group-item-header" style="font-size:25px; color:black">Correo: <?php echo $row['correo'];?></li>
 <li class="list-group-item-header" style="font-size:25px; color:black">Deudas: <?php echo $row['deudas'];?></li>
</br>
<li class="list-group-item-header" style="font-size:25px; color:black">Facturas del cliente</li>
</br>

 <?php foreach ($envio2 as $query3){ ?>
 <li class="list-group-item-header" style="font-size:25px; color:black">ID_factura: <?php echo $query3['id_factura'];?></li>
 <li class="list-group-item-header" style="font-size:25px; color:black">Fecha: <?php echo $query3['fecha'];?></li>
<li class="list-group-item-header" style="font-size:25px; color:black">Pedido: <?php echo $query3['id_pedido'];?></li>
<li class="list-group-item-header" style="font-size:25px; color:black"> <a href=detallesfactura.php?id_factura=<?php echo $query3['id_factura'];?> style="font-size:25px; color:black">Detalles</li>
<br/>

<?php
}
?>


</ul>
</div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>
 </body>
 </html>
