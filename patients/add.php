<?php

session_start();

if (!isset($_SESSION['user_id'])) {

    header("Location: ../login.php");

    exit();
}

include '../config/db.php';
include '../includes/header.php';

if (isset($_POST['submit'])) {

    $name = $_POST['name'];
    $dob = $_POST['dob'];
    $join_date = $_POST['join_date'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];

    $sql = "INSERT INTO patients 
    (name, dob, join_date, phone, address)
    
    VALUES 
    
    ('$name', '$dob', '$join_date', '$phone', '$address')";

    $result = mysqli_query($conn, $sql);

    if ($result) {
        echo "<div class='alert alert-success'>
                Patient Added Successfully
              </div>";
    } else {
        echo "<div class='alert alert-danger'>
                Failed to Add Patient
              </div>";
    }
}

include '../includes/header.php';

?>

<h2 class="mb-4">Add Patient</h2>

<form method="POST">

    <div class="mb-3">
        <label>Patient Name</label>

        <input type="text"
               name="name"
               class="form-control"
               required>
    </div>

    <div class="mb-3">
        <label>Date of Birth</label>

        <input type="date"
               name="dob"
               class="form-control"
               required>
    </div>

    <div class="mb-3">
        <label>Join Date</label>

        <input type="date"
               name="join_date"
               class="form-control"
               required>
    </div>

    <div class="mb-3">
        <label>Phone</label>

        <input type="text"
               name="phone"
               class="form-control">
    </div>

    <div class="mb-3">
        <label>Address</label>

        <textarea name="address"
                  class="form-control"></textarea>
    </div>

    <button type="submit"
            name="submit"
            class="btn btn-primary">

        Add Patient

    </button>

</form>