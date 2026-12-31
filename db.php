<?php
$host = "studentdb-maria.gl.umbc.edu";
$username = "shivp4";
$password = "shivp4";
$database = "shivp4";

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    error_log("Database connection failed: " . $conn->connect_error);
    die("Database connection failed.");
}

$conn->set_charset("utf8mb4");
?>
