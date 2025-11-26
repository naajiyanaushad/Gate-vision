<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'teacher') {
    http_response_code(403);
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized access']);
    exit();
}

include 'db.php';

$response = ['status' => 'error', 'message' => ''];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $exam_id = $_POST['exam_id'] ?? '';
    $question_text = trim($_POST['question_text'] ?? '');
    $option_a = trim($_POST['option_a'] ?? '');
    $option_b = trim($_POST['option_b'] ?? '');
    $option_c = trim($_POST['option_c'] ?? '');
    $option_d = trim($_POST['option_d'] ?? '');
    $correct_option = strtoupper(trim($_POST['correct_option'] ?? ''));

    if (empty($exam_id)) {
        $response['message'] = 'Please select an exam.';
    } elseif (empty($question_text)) {
        $response['message'] = 'Question text is required.';
    } elseif (empty($option_a) || empty($option_b) || empty($option_c) || empty($option_d)) {
        $response['message'] = 'All options are required.';
    } elseif (!in_array($correct_option, ['A', 'B', 'C', 'D'])) {
        $response['message'] = 'Invalid correct option.';
    } else {
        $stmt = $conn->prepare("INSERT INTO questions (exam_id, question_text, option_a, option_b, option_c, option_d, correct_option) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("issssss", $exam_id, $question_text, $option_a, $option_b, $option_c, $option_d, $correct_option);

        if ($stmt->execute()) {
            $new_question_id = $stmt->insert_id;
            $stmt->close();

            // Fetch exam name
            $exam_stmt = $conn->prepare("SELECT exam_name FROM exams WHERE id = ?");
            $exam_stmt->bind_param("i", $exam_id);
            $exam_stmt->execute();
            $exam_stmt->bind_result($exam_name);
            $exam_stmt->fetch();
            $exam_stmt->close();

            $response = [
                'status' => 'success',
                'message' => 'Question added successfully!',
                'id' => $new_question_id,
                'exam_name' => $exam_name,
                'question_text' => $question_text,
                'option_a' => $option_a,
                'option_b' => $option_b,
                'option_c' => $option_c,
                'option_d' => $option_d,
                'correct_option' => $correct_option
            ];
        } else {
            $response['message'] = 'Database error: ' . $stmt->error;
        }
    }
} else {
    $response['message'] = 'Invalid request method.';
}

echo json_encode($response);
mysqli_close($conn);
?>
