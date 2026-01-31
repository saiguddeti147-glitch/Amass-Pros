<?php
session_start();
include "db.php";

$crm = $_SESSION['crm_id'];

$sql = "UPDATE customers SET
 referral_number=?,
 nominee_name=?,
 nominee_relation=?,
 aadhaar=?,
 pan=?,
 address=?,
 bank_name=?,
 account_no=?,
 ifsc=?,
 upi=?
 WHERE crm_id=?";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "sssssssssss",
 $_POST['referral_number'],
 $_POST['nominee_name'],
 $_POST['nominee_relation'],
 $_POST['aadhaar'],
 $_POST['pan'],
 $_POST['address'],
 $_POST['bank_name'],
 $_POST['account_no'],
 $_POST['ifsc'],
 $_POST['upi'],
 $crm
);

mysqli_stmt_execute($stmt);

echo "✅ AMASS Registration Completed";
?>
