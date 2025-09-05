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
    <title>Admit Patient</title>
    
</head>
<body>
    <link rel="stylesheet" href="css/style.css">
<div class="container">
    <h1>Hospital Data Management System</h1>
    <hr>
    <h1>Admit New Patient</h1>
    <form action="controller.php" method="post">
        <input type="text" name="name" placeholder="Patient Name" required>
        <input type="number" name="age" placeholder="Age" required>
        <select name="gender">
            <option>Male</option>
            <option>Female</option>
            <option>Other</option>
        </select>
        <textarea name="reason_for_admission" placeholder="Reason for Admission" required></textarea>
        <input type="date" name="admission_date" required>
        <button type="submit" name="admit_patient">Admit</button>
    </form>
</div>
</body>
</html>
