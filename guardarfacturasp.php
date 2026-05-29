<?php
   include("conexion.php");
   $query=mysqli_query($conexion,"SELECT id from clientes");
   $query2=mysqli_query($conexion, "SELECT nro_orden from pedidos");
   $query3 = mysqli_query($conexion, "SELECT id_factura from factura");
   $query4 = mysqli_query($conexion, "SELECT idproductos from productos");
?>
<!DOCTYPE html>
   <html>
   <head>
     <title>Guardar factura</title>
       <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
       <link rel="stylesheet" href="css/estilos.css" type"text/css">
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
   <h1 style="text-align:center; color:#fed358" > Guardar factura </h1>
   <br/>
<br/>

   <div class="input-group mb-3" style="width:30%;margin-left:35%;margin-top:0%;">
     <label for="inputGroupSelect01"  class="input-group-text" style="color:#2f3052">ID del cliente</label>
     <form method="POST" action="guardarfactura.php" enctype="multipart/form-data">
       <select name="id_cliente" class="form-select" id="inputGroupSelect01">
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
  <label for="exampleInputDate1" class="form-label" style="color:#2f3052">Fecha</label>
  <input name="fecha" type="date" class="form-control" >
  </div>
    <div class="input-group mb-3" style="width:30%;margin-left:35%;margin-top:0%;">
    <label for="inputGroupSelect01"  class="input-group-text" style="color:#2f3052">ID pedido</label>
  <select name="id_pedido" class="form-select" id="inputGroupSelect01">
    <?php while($datos2 = mysqli_fetch_array($query2))
    {
      ?>

    <option><?php echo $datos2['nro_orden']?></option>
    <?php
  }
    ?>
  </select>
</div>
   <input type="submit" class="btn btn-dark" style="width:30%;margin-left:35%;margin-top:0%;" value="Guardar">
 </form>
</br>
</br>
   <h1 style="text-align:center; color:#fed358" > Guardar detalles de factura</h1>
 </br>
<div class="input-group mb-3" style="width:30%;margin-left:35%;margin-top:0%;">
  <label for="inputGroupSelect01"  class="input-group-text" style="color:#2f3052">ID factura</label>
  <form method="POST" action="guardardetallesfactura.php" enctype="multipart/form-data">
    <select name="id_factura" class="form-select" id="inputGroupSelect01">
   <?php while($datos3 = mysqli_fetch_array($query3))
   {
     ?>

   <option><?php echo $datos3['id_factura']?></option>
   <?php
 }
   ?>
 </select>
</div>
<div class="input-group mb-3" style="width:30%;margin-left:35%;margin-top:0%;">
<label for="inputGroupSelect01"  class="input-group-text" style="color:#2f3052">ID producto</label>
<select name="id_producto" class="form-select" id="inputGroupSelect01">
<?php while($datos4 = mysqli_fetch_array($query4))
{
  ?>

<option value="1"><?php echo $datos4['idproductos']?></option>
<?php
}
?>
</select>
</div>

 <div class="mb-3" style="width:30%;margin-left:35%;margin-top:0%;">
<label for="exampleInputDate1" class="form-label" style="color:#2f3052">Cantidad</label>
<input name="cantidad" type="number" class="form-control" >
</div>
<div class="mb-3" style="width:30%;margin-left:35%;margin-top:0%;">
<label for="exampleInputDate1" class="form-label" style="color:#2f3052">Precio</label>
<input name="precio" type="number" class="form-control" >
</div>
<input type="submit" class="btn btn-dark" style="width:30%;margin-left:35%;margin-top:0%;" value="Guardar">
</form>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>
 </body>
 </html>
