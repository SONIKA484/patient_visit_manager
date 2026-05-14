<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

include '../config/db.php';

if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);

    // 1. First, delete all visits associated with this patient
    $delete_visits = "DELETE FROM visits WHERE patient_id = '$id'";
    mysqli_query($conn, $delete_visits);

    // 2. Then, delete the patient
    $delete_patient = "DELETE FROM patients WHERE patient_id = '$id'";
    
    if (mysqli_query($conn, $delete_patient)) {
        header("Location: list.php?msg=deleted");
    } else {
        echo "Error deleting record: " . mysqli_error($conn);
    }
} else {
    header("Location: list.php");
}
?>