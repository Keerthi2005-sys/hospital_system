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
    <title>Generate Bill</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="container">
    <h1>Hospital Data Management System</h1>
    <hr>
    <h2>Generate Bill</h2>
    <form action="controller.php" method="post">
        <select name="patient_id" required>
            <option value="">Select Patient</option>
            <?php
            $res = $conn->query("SELECT id, name FROM patients WHERE total_bill IS NULL");
            while($row = $res->fetch_assoc()) {
                echo "<option value='{$row['id']}'>{$row['name']}</option>";
            }
            ?>
        </select>
        <input type="number" name="room_charges" placeholder="Room Charges" required>
        <input type="number" name="medicine_charges" placeholder="Medicine Charges" required>
        <input type="number" name="doctor_fee" placeholder="Doctor Fee" required>
        <button type="submit" name="generate_bill">Generate</button>
    </form>
</div>
</body>
</html>
