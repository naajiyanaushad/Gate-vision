<?php
include 'db.php';

header('Content-Type: application/json'); 
header('Access-Control-Allow-Origin: *');

ob_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $exam_name = trim($_POST['exam_name']);
    $department = trim($_POST['department']);
    $subject = trim($_POST['subject']);
    $exam_date = trim($_POST['exam_date']);

    // Validate required fields
    if (empty($exam_name) || empty($department) || empty($subject) || empty($exam_date)) {
        ob_end_clean();
        echo json_encode(["status" => "error", "message" => "All fields are required!"]);
        exit;
    }

    $query = "INSERT INTO exams (exam_name, department, subject, exam_date) VALUES (?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "ssss", $exam_name, $department, $subject, $exam_date);

    if (mysqli_stmt_execute($stmt)) {
        $exam_id = mysqli_insert_id($conn);
        $response = [
            "status" => "success",
            "id" => $exam_id,
            "exam_name" => $exam_name,
            "department" => $department,
            "subject" => $subject,
            "exam_date" => $exam_date
        ];
    } else {
        $response = ["status" => "error", "message" => "Failed to add exam"];
    }

    mysqli_stmt_close($stmt);
} else {
    $response = ["status" => "error", "message" => "Invalid request"];
}

ob_end_clean();
echo json_encode($response);
exit;
?>
