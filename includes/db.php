<?php
$host = "localhost";
$user = "root"; 
$pass = "12345678"; 
$dbname = "attendance_app";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
