<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'student') {
    header("Location: index.php");
    exit();
}

include 'db.php';

// Validate exam access
$exam_id = isset($_GET['exam_id']) ? intval($_GET['exam_id']) : 0;
if ($exam_id <= 0) {
    die("Invalid exam ID");
}

// Fetch exam details 
$exam_query = "SELECT id, exam_name, department, subject FROM exams WHERE id = ?";
$stmt = $conn->prepare($exam_query);
$stmt->bind_param("i", $exam_id);
$stmt->execute();
$result = $stmt->get_result();
$exam_details = $result->fetch_assoc();
$stmt->close();

// If no exam found
if (!$exam_details) {
    die("Exam not found");
}

// Fetch questions for the selected exam
$query = "SELECT id, question_text, option_a, option_b, option_c, option_d, correct_option FROM questions WHERE exam_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $exam_id);
$stmt->execute();
$result = $stmt->get_result();

$questions = [];
while ($row = $result->fetch_assoc()) {
    $questions[] = $row;
}

$stmt->close();
$conn->close();

// Set a default duration of 60 minutes if not specified in exam details
$exam_duration = 60; // minutes
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Exam - <?php echo htmlspecialchars($exam_details['exam_name']); ?></title>
    <link rel="stylesheet" href="styles.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        /* (Previous CSS remains the same) */
    </style>
</head>
<body>
    <div class="exam-container">
        <div class="exam-header">
            <div class="exam-info">
                <h2><?php echo htmlspecialchars($exam_details['exam_name']); ?></h2>
                <p><?php echo htmlspecialchars($exam_details['department'] . ' - ' . $exam_details['subject']); ?></p>
            </div>
            <div class="timer" id="timer"></div>
        </div>

        <div class="status-summary">
            <div class="status-item">
                Total Questions: <span id="total-questions"><?php echo count($questions); ?></span>
            </div>
            <div class="status-item">
                Answered: <span id="answered-count">0</span>
            </div>
            <div class="status-item">
                Skipped: <span id="skipped-count">0</span>
            </div>
            <div class="status-item">
                Correct: <span id="correct-count">0</span>
            </div>
        </div>

        <div id="question-container">
            <h2 id="question-number">Question 1</h2>
            <p id="question-text"></p>
            <div id="options-container" class="options-container"></div>

            <div class="navigation">
                <button id="prev-question" disabled>Previous</button>
                <button id="skip-question">Skip</button>
                <button id="next-question">Next</button>
            </div>
        </div>

        <div id="exam-submit-section" class="submit-exam" style="display: none;">
            <h2>Exam Completed</h2>
            <p id="total-score"></p>
            <button id="submit-exam">Submit Exam</button>
        </div>
    </div>

    <script>
        const examData = {
            questions: <?php echo json_encode($questions); ?>,
            examDetails: {
                id: <?php echo $exam_id; ?>,
                name: "<?php echo htmlspecialchars($exam_details['exam_name']); ?>"
            },
            currentQuestionIndex: 0,
            selectedAnswers: {},
            skippedQuestions: new Set(),
            answeredQuestions: new Set(),
            totalTime: <?php echo $exam_duration * 60; ?>, // Convert minutes to seconds
            remainingTime: <?php echo $exam_duration * 60; ?>,
            status: {
                total: <?php echo count($questions); ?>,
                answered: 0,
                skipped: 0,
                correct: 0
            }
        };

        // (Rest of the JavaScript remains the same as in the previous version)
    </script>
</body>
</html>