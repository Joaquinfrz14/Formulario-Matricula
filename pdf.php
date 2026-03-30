<?php
require('fpdf/fpdf.php');

$nombre        = $_POST['nombre'];
$apellido      = $_POST['apellido'];
$rut           = $_POST['rut'];
$dir           = $_POST['dir'];
$civil         = $_POST['civil'];
$cel           = $_POST['cel'];
$ingresos      = $_POST['ingresos'];
$correo        = $_POST['correo'];
$escuela       = $_POST['escuela'];
$carrera       = $_POST['carrera'];
$arancel       = $_POST['arancel'];
$cuotas        = $_POST['cuotas'];
$cuota_mensual = $_POST['cuota_mensual'];
$aval          = $_POST['aval'];
$fecha         = date('d/m/Y H:i');

$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 16);
$pdf->Cell(0, 10, 'Comprobante de Matricula', 0, 1, 'C');

$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(0, 8, 'Datos del Estudiante', 0, 1);
$pdf->Ln(2);

$pdf->SetFont('Arial', '', 11);
$pdf->Cell(60, 8, 'Nombre:');
$pdf->Cell(0, 8, $nombre . ' ' . $apellido);
$pdf->Ln();

$pdf->Cell(60, 8, 'RUT:');
$pdf->Cell(0, 8, $rut);
$pdf->Ln();

$pdf->Cell(60, 8, 'Correo:');
$pdf->Cell(0, 8, $correo);
$pdf->Ln();

$pdf->Cell(60, 8, 'Celular:');
$pdf->Cell(0, 8, $cel);
$pdf->Ln();

$pdf->Cell(60, 8, 'Direccion:');
$pdf->Cell(0, 8, $dir);
$pdf->Ln();

$pdf->Cell(60, 8, 'Estado civil:');
$pdf->Cell(0, 8, $civil);
$pdf->Ln();

$pdf->Cell(60, 8, 'Ingresos mensuales:');
$pdf->Cell(0, 8, '$' . number_format($ingresos, 0, ',', '.'));
$pdf->Ln();

$pdf->Ln(5);

$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(0, 8, 'Carrera y Pago', 0, 1);
$pdf->Ln(2);

$pdf->SetFont('Arial', '', 11);
$pdf->Cell(60, 8, 'Escuela:');
$pdf->Cell(0, 8, $escuela);
$pdf->Ln();

$pdf->Cell(60, 8, 'Carrera:');
$pdf->Cell(0, 8, $carrera);
$pdf->Ln();

$pdf->Cell(60, 8, 'Arancel anual:');
$pdf->Cell(0, 8, '$' . number_format($arancel, 0, ',', '.'));
$pdf->Ln();

$pdf->Cell(60, 8, 'Numero de cuotas:');
$pdf->Cell(0, 8, $cuotas . ' cuotas');
$pdf->Ln();

$pdf->Cell(60, 8, 'Cuota mensual:');
$pdf->Cell(0, 8, '$' . number_format($cuota_mensual, 0, ',', '.'));
$pdf->Ln();

if ($aval != '') {
    $pdf->Ln(5);
    $pdf->SetFont('Arial', 'B', 11);
    $pdf->Cell(0, 8, 'Aval requerido: ' . $aval, 0, 1);
}

$pdf->Output('I', 'comprobante.pdf');
?>
