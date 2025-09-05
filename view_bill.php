<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}
include 'includes/db_config.php';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Patient Bills</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="container">
    <h1>Hospital Data Management System</h1>
    <hr>
    <h1>Patient Bills</h1>
    <table>
        <tr><th>Name</th><th>Room</th><th>Medicine</th><th>Doctor Fee</th><th>Total</th></tr>
        <?php
        $res = $conn->query("SELECT * FROM patients WHERE total_bill IS NOT NULL");
        while($row = $res->fetch_assoc()) {
            echo "<tr>
                <td>{$row['name']}</td>
                <td>{$row['room_charges']}</td>
                <td>{$row['medicine_charges']}</td>
                <td>{$row['doctor_fee']}</td>
                <td>{$row['total_bill']}</td>
            </tr>";
        }
        ?>
    </table>
</div>
</body>
</html>
