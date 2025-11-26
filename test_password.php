<?php
include 'db.php'; // Ensure this file correctly connects to your database

$username = 'johndoe';  // Change to the username you inserted
$entered_password = 'teacher123';  // The password you're testing

// Fetch the hashed password from the database
$query = "SELECT password FROM teachers WHERE username = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if ($user) {
    $stored_hash = $user['password'];

    // Verify the password against the stored hash
    if (password_verify($entered_password, $stored_hash)) {
        echo "✅ Password matches! You can log in.";
    } else {
        echo "❌ Password does NOT match!";
    }
} else {
    echo "❌ User not found!";
}
?>
