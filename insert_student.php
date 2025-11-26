<?php
include 'db.php'; // Make sure this file correctly connects to your database

$username = 'rishal';
$email = 'rishal@example.com';
$password = password_hash("rishal123", PASSWORD_DEFAULT); // Correct hashing method

$sql = "INSERT INTO students (username, email, password) VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $username, $email, $password);
$stmt->execute();

echo "✅ student added successfully!";
?>
