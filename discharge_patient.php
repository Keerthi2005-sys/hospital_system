<?php
include 'includes/db_config.php';
$id = $_GET['id'];
$date = date('Y-m-d');
$conn->query("UPDATE patients SET discharge_date='$date' WHERE id=$id");
header("Location: dashboard.php");
?>
