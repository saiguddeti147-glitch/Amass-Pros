<?php
session_start();
include "db.php";

if ($_POST['password'] !== $_POST['confirm_password']) {
    die("Password mismatch");
}

$_SESSION['otp'] = rand(100000, 999999);
$_SESSION['step1'] = $_POST;

echo "OTP sent (Demo OTP: ".$_SESSION['otp'].")";
?>

<form action="verify_otp.php" method="POST">
<input type="text" name="otp" placeholder="Enter OTP" required>
<button type="submit">Verify OTP</button>
</form>
