
<?php
require("fpdf185/fpdf.php");
include "db.php";

$q = mysqli_query($conn, "SELECT * FROM customers");

$pdf = new FPDF('L', 'mm', 'A4'); // Landscape
$pdf->AddPage();

/* Title */
$pdf->SetFont('Arial','B',16);
$pdf->Cell(0,10,'AMASS - Customers List',0,1,'C');
$pdf->Ln(3);

/* Header */
$pdf->SetFont('Arial','B',9);
$pdf->SetFillColor(63,93,42);
$pdf->SetTextColor(255);

/* Column widths (TOTAL ≈ 277mm) */
$w = [
  18,  // CRM
  28,  // Name
  22,  // Mobile
  55,  // Email
  22,  // Referral
  25,  // Nominee
  22,  // Relation
  30,  // Aadhaar
  22,  // PAN
  33   // Created
];

$headers = [
  'CRM ID','Name','Mobile','Email',
  'Referral','Nominee','Relation',
  'Aadhaar','PAN','Created'
];

foreach ($headers as $i => $h) {
    $pdf->Cell($w[$i], 8, $h, 1, 0, 'C', true);
}
$pdf->Ln();

/* Data */
$pdf->SetFont('Arial','',8);
$pdf->SetTextColor(0);

while ($row = mysqli_fetch_assoc($q)) {

    $pdf->Cell($w[0], 8, $row['crm_id'], 1);
    $pdf->Cell($w[1], 8, $row['name'], 1);
    $pdf->Cell($w[2], 8, $row['mobile'], 1);

    /* Email auto-fit */
    $x = $pdf->GetX();
    $y = $pdf->GetY();
    $pdf->MultiCell($w[3], 8, $row['email'], 1);
    $pdf->SetXY($x + $w[3], $y);

    $pdf->Cell($w[4], 8, $row['referral_number'], 1);
    $pdf->Cell($w[5], 8, $row['nominee_name'], 1);
    $pdf->Cell($w[6], 8, $row['nominee_relation'], 1);
    $pdf->Cell($w[7], 8, $row['aadhaar'], 1);
    $pdf->Cell($w[8], 8, $row['pan'], 1);
    $pdf->Cell($w[9], 8, $row['created_at'], 1);

    $pdf->Ln();
}

$pdf->Output("I", "AMASS_Customers.pdf");

?>
