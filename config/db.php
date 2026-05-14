<?php

$host = "localhost";
$username = "root";
$password = "";
$database = "patient_visit_manager";

$conn = mysqli_connect($host, $username, $password, $database);   //This line creates connection between:php and mysql database using mysqli_connect() function. It takes four parameters: host, username, password, and database name.

if (!$conn) {
    die("Connection Failed: " . mysqli_connect_error());
}

?>