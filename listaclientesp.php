<?php
   include("conexion.php");
?>
<!DOCTYPE html>
<html>
  <head>
    <title>Clientes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
    <link rel="stylesheet" href="css/estilos3.css" type"text/css">
  </head>
  <body>
    <?php
    $clientes = "SELECT * FROM clientes";
    $resClientes = $conexion-> query($clientes)
    ?>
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
  <h2 style="color:#061654; width:30%;margin-left:35%;margin-top:5%;"> Lista de clientes</h2>
   <table class="table table-transparent" style="width:30%;margin-left:35%;margin-top:2%;">
     <thead>
       <tr>
         <th scope= "col" style="color:#061654">ID</th>
         <th scope= "col" style="color:#061654">Nombre</th>
         <th scope= "col" style="color:#061654">Telefono</th>
         <th scope= "col" style="color:#061654">Correo</th>
         <th scope= "col" style="color:#061654">Deudas</th>
       </tr>
     </thead>
     <tbody>
       <?php foreach ($resClientes as $row){?>
       <tr>
       <td style="color:#061654"><?php echo $row['id']?></td>
       <td style="color:#061654"><?php echo $row['nombre']?></td>
       <td style="color:#061654"><?php echo $row['telefono']?></td>
       <td style="color:#061654"><?php echo $row['correo']?></td>
       <td style="color:#061654"><?php echo $row['deudas']?></td>
       <td style="color:#061654"><a href="borrar_cliente.php?id=<?php echo $row['id'];?>" style="color:#061654"> Borrar</td>
       <td style="color:#061654"><a href="modificarclientesp.php?id=<?php echo $row['id'];?>" style="color:#061654"> Modificar</td>
       <td style="color:#061654"><a href="historialclientesp.php?id=<?php echo $row['id'];?>" style="color:#061654"> Historial</td>

       <?php
     }
    ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>
  </body>
</html>
