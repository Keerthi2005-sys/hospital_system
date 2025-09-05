<?php
session_start();
include 'includes/db_config.php';


if (isset($_POST['login'])) {
    $u = $_POST['username'];
    $p = md5($_POST['password']);
    $res = $conn->query("SELECT * FROM users WHERE username='$u' AND password='$p'");
    if ($res->num_rows === 1) {
        $_SESSION['username'] = $u;
        header("Location: dashboard.php");
    } else {
        echo "Invalid credentials";
    }
}

if (isset($_POST['admit_patient'])) {
    $stmt = $conn->prepare("INSERT INTO patients (name, age, gender, reason_for_admission, admission_date) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sisss", $_POST['name'], $_POST['age'], $_POST['gender'], $_POST['reason_for_admission'], $_POST['admission_date']);
    $stmt->execute();
    header("Location: dashboard.php");
}

if (isset($_POST['generate_bill'])) {
    $id = $_POST['patient_id'];
    $room = $_POST['room_charges'];
    $med = $_POST['medicine_charges'];
    $fee = $_POST['doctor_fee'];
    $total = $room + $med + $fee;
    $conn->query("UPDATE patients SET room_charges=$room, medicine_charges=$med, doctor_fee=$fee, total_bill=$total WHERE id=$id");
    header("Location: dashboard.php");
}
if (isset($_POST['modify_patient'])) {
    $stmt = $conn->prepare("UPDATE patients SET name=?, age=?, gender=?, reason_for_admission=?, admission_date=? WHERE id=?");
    $stmt->bind_param("sisssi", $_POST['name'], $_POST['age'], $_POST['gender'], $_POST['reason_for_admission'], $_POST['admission_date'], $_POST['id']);
    $stmt->execute();
    header("Location: dashboard.php");
}

?>

