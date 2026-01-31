<?php
session_start();
if (!isset($_SESSION['customer'])) {
    header("Location: login.php");
}
echo "<h2>Welcome Customer</h2>";
echo "CRM ID: ".$_SESSION['customer'];
?>
