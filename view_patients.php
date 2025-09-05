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
    <title>All Patients</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="container">
    <h1>Hospital Data Management System</h1>
    <hr>
    <h2>All Patients</h2>
    <table>
        <tr>
            <th>Name</th>
            <th>Age</th>
            <th>Gender</th>
            <th>Admit Date</th>
            <th>Reason for Admission</th>
            <th>Actions</th>
        </tr>
        <?php
        $res = $conn->query("SELECT * FROM patients");
        while($row = $res->fetch_assoc()) {
            echo "<tr>
                <td>{$row['name']}</td>
                <td>{$row['age']}</td>
                <td>{$row['gender']}</td>
                <td>{$row['admission_date']}</td>
                <td>{$row['reason_for_admission']}</td>
                <td>
                    <a href='modify_patient.php?id={$row['id']}'>Modify</a> |
                    <a href='delete_patient.php?id={$row['id']}'>Delete</a> |
                    <a href='discharge_patient.php?id={$row['id']}'>Discharge</a>
                </td>
            </tr>";
        }
        ?>
    </table>
</div>
</body>
</html>
