<?php
   include("conexion.php");
   $query=mysqli_query($conexion,"SELECT id FROM clientes");
?>
<?php
$nro_orden = $_REQUEST['nro_orden'];
$query2 = "SELECT * FROM pedidos WHERE nro_orden='$nro_orden'";
$envio = $conexion->query($query2);
$row =$envio->fetch_assoc(); ?>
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
   <h1 style="text-align:center; color:#fed358" > Guardar pedidos </h1>
   <br/>
   <div class="input-group mb-3" style="width:30%;margin-left:35%;margin-top:0%;">
    <label for="inputGroupSelect01" class="input-group-text" style="color:#2f3052;">ID del cliente</label>
        <form method="POST" action="modificarpedidosp.php?nro_orden=<?php echo $row['nro_orden'];?>" enctype="multipart/form-data">
        <select name="cliente" class="form-select" id="inputGroupSelect01">
          <option selected><?php echo $row['cliente'];?></option>
          <?php while($datos = mysqli_fetch_array($query))
          {
            ?>

          <option><?php echo $datos['id']?></option>
          <?php
        }
          ?>
      </select>
      </div>
      <div class="mb-3" style="width:30%;margin-left:35%;margin-top:0%;">
        <label for="exampleInputText1" class="form-label" style="color:#2f3052">Direccion</label>
        <input name="direccion" type="text" class="form-control" value="<?php echo $row['direccion'];?>">
      </div>
      <div class="mb-3" style="width:30%;margin-left:35%;margin-top:0%;">
        <label for="exampleInputDate1" class="form-label" style="color:#2f3052">Fecha</label>
        <input name="fecha" type="date" class="form-control" value="<?php echo $row['fecha'];?>">
      </div>
      <div class="mb-3" style="width:30%;margin-left:35%;margin-top:0%;">
        <label for="exampleInputNumber1" class="form-label" style="color:#5f3b23">Codigo Postal</label>
        <input name="codigo_postal" type="number" class="form-control" value="<?php echo $row['codigo_postal']?>">
      </div>
      <div class="input-group mb-3" style="width:30%;margin-left:35%;margin-top:0%;">
        <label for="exampleInputText1" class="input-group-text" style="color:#2f3052">Estado</label>
        <select name="estado" class="form-select" id="inputGroupSelect01" mulitple>
          <option selected><?php echo $row['estado']?></option>
          <option>Realizado</option>
          <option>En proceso</option>
          <option>Cancelado</option>
        </select>
      </div>
      <input type="submit" class="btn btn-dark" style="width:30%;margin-left:35%;margin-top:0%;" value="Guardar">
    </form>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>
 </body>
 </html>
