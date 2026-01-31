<?php
include "db.php";

$result = mysqli_query($conn, "SELECT * FROM customers");

echo "<h2>AMASS Admin Dashboard</h2>";
echo "<table border='1'>
<tr>
<th>CRM ID</th><th>Name</th><th>Email</th><th>Mobile</th><th>Created</th>
</tr>";

while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>
    <td>{$row['crm_id']}</td>
    <td>{$row['name']}</td>
    <td>{$row['email']}</td>
    <td>{$row['mobile']}</td>
    <td>{$row['created_at']}</td>
    </tr>";
}
echo "</table>";
?>
