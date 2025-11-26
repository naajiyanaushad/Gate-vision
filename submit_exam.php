<?php
session_start();
include 'db.php';

// Ensure student is logged in
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'student') {
    die(json_encode(["error" => "Unauthorized access."]));
}

// Read JSON data from request
$data = json_decode(file_get_contents("php://input"), true);

// Validate required fields
if (!isset($data['exam_id']) || !isset($data['answers']) || !is_array($data['answers'])) {
    die(json_encode(["error" => "Invalid data received."]));
}

$exam_id = intval($data['exam_id']);
$student_id = $_SESSION['user_id']; // Ensure this is set in your login system
$answers = $data['answers'];

try {
    $conn->begin_transaction();

    // Prepare statement to insert student answers
    $stmt_answers = $conn->prepare("INSERT INTO student_answers (student_id, exam_id, question_id, selected_option, is_correct) VALUES (?, ?, ?, ?, ?)");

    // Track for result statistics
    $total_questions = count($answers);
    $correct_questions = 0;

    foreach ($answers as $question_id => $selected_option) {
        // Fetch the correct option for this question
        $correct_stmt = $conn->prepare("SELECT correct_option FROM questions WHERE id = ?");
        $correct_stmt->bind_param("i", $question_id);
        $correct_stmt->execute();
        $result = $correct_stmt->get_result();
        $question_data = $result->fetch_assoc();
        $correct_stmt->close();

        // Determine if the answer is correct
        $is_correct = ($question_data['correct_option'] === $selected_option) ? 1 : 0;
        
        if ($is_correct) {
            $correct_questions++;
        }

        // Insert student's answer
        $stmt_answers->bind_param("iisis", $student_id, $exam_id, $question_id, $selected_option, $is_correct);
        $stmt_answers->execute();
    }

    $conn->commit();
    
    echo json_encode([
        "success" => "Exam submitted successfully!",
        "total_questions" => $total_questions,
        "correct_questions" => $correct_questions
    ]);
} catch (Exception $e) {
    $conn->rollback();
    echo json_encode(["error" => "Error submitting exam: " . $e->getMessage()]);
}

$stmt_answers->close();
$conn->close();
?>