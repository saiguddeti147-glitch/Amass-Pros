<?php
session_start();
include "db.php";

if ($_POST['otp'] != $_SESSION['otp']) {
    die("Invalid OTP");
}

$data = $_SESSION['step1'];
$hash = password_hash($data['password'], PASSWORD_DEFAULT);

/* CRM ID */
$q = mysqli_query($conn, "SELECT MAX(id) AS maxid FROM customers");
$r = mysqli_fetch_assoc($q);
$next = $r['maxid'] + 1;
$crm_id = "CRM" . str_pad($next, 4, "0", STR_PAD_LEFT);

$sql = "INSERT INTO customers (crm_id, name, mobile, email, password)
        VALUES (?, ?, ?, ?, ?)";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "sssss",
    $crm_id, $data['name'], $data['mobile'], $data['email'], $hash
);

mysqli_stmt_execute($stmt);

$_SESSION['crm_id'] = $crm_id;
header("Location: step2_register.php");
?>
