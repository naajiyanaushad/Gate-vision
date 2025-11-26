<?php
$host = "localhost";
$user = "root";  // Change if needed
$pass = "";      // Your MySQL password
$dbname = "gate_vision";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>