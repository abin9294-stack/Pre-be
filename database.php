<?php

// 1. DATABASE CONNECTION
$host = "localhost";
$username = "root";
$password = ""; // Leave blank for XAMPP default
$dbname = "employee_crud";

$conn = mysqli_connect($host, $username, $password, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

