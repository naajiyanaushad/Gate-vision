<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $role = $_POST['role'];

    // Select from correct table based on role
    $query = ($role == "student") ? "SELECT * FROM students WHERE username = ?" : "SELECT * FROM teachers WHERE username = ?";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    // Check if user exists and password matches
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['username'] = $username;
        $_SESSION['role'] = $role;
        header("Location: " . ($role == "student" ? "student_dashboard.php" : "teacher_dashboard.php"));
    } else {
        echo "Invalid username or password.";
    }
}
?>
