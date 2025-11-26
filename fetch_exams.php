<?php
session_start();
include 'db.php';

if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'student') {
    echo json_encode([]);
    exit();
}

$department = isset($_GET['department']) ? $_GET['department'] : '';
$subject = isset($_GET['subject']) ? $_GET['subject'] : '';

if (empty($department) || empty($subject)) {
    echo json_encode([]);
    exit();
}

$query = "SELECT id, exam_name, exam_date FROM exams WHERE department = ? AND subject = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("ss", $department, $subject);
$stmt->execute();
$result = $stmt->get_result();

$exams = [];
while ($row = $result->fetch_assoc()) {
    $exams[] = $row;
}

echo json_encode($exams);
$stmt->close();
$conn->close();
?>
