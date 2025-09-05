<?php
include 'includes/header.php';
include 'includes/db_config.php';

$id = $_GET['id'];
$res = $conn->query("SELECT * FROM patients WHERE id=$id");
$data = $res->fetch_assoc();
?>

<h2>Modify Patient</h2>
<form action="controller.php" method="post">
    <link rel="stylesheet" href="css/style.css">
    
    <input type="hidden" name="id" value="<?= $data['id'] ?>">
    <input type="text" name="name" value="<?= $data['name'] ?>" required><br>
    <input type="number" name="age" value="<?= $data['age'] ?>" required><br>
    <select name="gender">
        <option <?= $data['gender'] == 'Male' ? 'selected' : '' ?>>Male</option>
        <option <?= $data['gender'] == 'Female' ? 'selected' : '' ?>>Female</option>
        <option <?= $data['gender'] == 'Other' ? 'selected' : '' ?>>Other</option>
    </select><br>
    <textarea name="reason_for_admission"><?= $data['reason_for_admission'] ?></textarea><br>
    <input type="date" name="admission_date" value="<?= $data['admission_date'] ?>" required><br>
    <button type="submit" name="modify_patient">Update</button>
</form>
