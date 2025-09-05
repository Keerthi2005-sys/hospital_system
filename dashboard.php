<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="container">
    <h1>Hospital Data Management System</h1>
    <hr>
    <h2>Dashboard</h2>
    <ul>
        <li><a href="admit_patient.php">Admit Patient</a></li>
        <li><a href="view_patients.php">View Patients</a></li>
        <li><a href="generate_bill.php">Generate Bill</a></li>
        <li><a href="view_bill.php">View Bills</a></li>
        <li><a href="logout.php">Logout</a></li>
    </ul>
</div>
</body>
</html>
