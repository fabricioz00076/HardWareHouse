<?php
require('fdpdf/fpdf.php');
class PDF extends FPDF
{
// Cabecera de página
function Header()
{
    // Logo
    // Arial bold 15
    $this->SetFont('Arial','B',15);
    // Movernos a la derecha
    $this->Cell(80);
    // Título
    $this->Cell(32,10,'Pedidos',1,0,'C');
    // Salto de línea
    $this->Ln(20);
    $this->Cell(20,10,'Orden', 1, 0, 'C', 0);
    $this->Cell(35,10,'ID cliente', 1, 0, 'C', 0);
    $this->Cell(35,10,'Direccion', 1, 0, 'C', 0);
    $this->Cell(45,10,'Fecha', 1, 0, 'C', 0);
    $this->Cell(30,10,'CP', 1, 0, 'C', 0);
    $this->Cell(30,10,'Estado', 1, 1, 'C', 0);
}

// Pie de página
function Footer()
{
    // Posición: a 1,5 cm del final
    $this->SetY(-15);
    // Arial italic 8
    $this->SetFont('Arial','I',8);
    // Número de página
    $this->Cell(0,10,utf8_decode('Página ').$this->PageNo().'/{nb}',0,0,'C');
}
}
      require('conexion.php');
           $query = "SELECT * FROM factura WHERE fecha BETWEEN '$fechainicial' and '$fechafinal'";
           $envio = $conexion->query($query);

$pdf = new PDF();
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetFont('Arial','',16);

while($row=$envio->fetch_assoc()){
  $pdf->Cell(20,10,$row['nro_orden'], 1, 0, 'C', 0);
  $pdf->Cell(35,10,$row['cliente'], 1, 0, 'C', 0);
  $pdf->Cell(35,10,$row['direccion'], 1, 0, 'C', 0);
  $pdf->Cell(45,10,$row['fecha'], 1, 0, 'C', 0);
  $pdf->Cell(30,10,$row['codigo_postal'], 1, 0, 'C', 0);
  $pdf->Cell(30,10,$row['estado'], 1, 1, 'C', 0);

}
$pdf->Output();
?>
