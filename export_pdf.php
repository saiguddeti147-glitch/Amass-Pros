<?php
require("fpdf.php");
include "db.php";

$crm = $_GET['crm'];

$q = mysqli_query($conn, "SELECT * FROM customers WHERE crm_id='$crm'");
$row = mysqli_fetch_assoc($q);

$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont("Arial","B",14);

$pdf->Cell(0,10,"AMASS Customer Registration",1,1,"C");

$pdf->SetFont("Arial","",12);
$pdf->Cell(0,10,"CRM ID: ".$row['crm_id'],0,1);
$pdf->Cell(0,10,"Name: ".$row['name'],0,1);
$pdf->Cell(0,10,"Email: ".$row['email'],0,1);
$pdf->Cell(0,10,"Mobile: ".$row['mobile'],0,1);
$pdf->Cell(0,10,"Address: ".$row['address'],0,1);

$pdf->Output();
?>
