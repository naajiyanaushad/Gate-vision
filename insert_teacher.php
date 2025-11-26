<?php
include 'db.php'; // Make sure this file correctly connects to your database

$username = 'johndoe';
$email = 'johndoe@example.com';
$password = password_hash("teacher123", PASSWORD_DEFAULT); // Correct hashing method

$sql = "INSERT INTO teachers (username, email, password) VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $username, $email, $password);
$stmt->execute();

echo "✅ Teacher added successfully!";
?>
