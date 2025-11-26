<?php
session_start();
include 'db.php';

if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'student') {
    header("Location: index.html");
    exit();
}

$username = $_SESSION['username'];

// Fetch the latest result for the student
$stmt = $conn->prepare("SELECT subject, score, total, percentage FROM results WHERE username=? ORDER BY id DESC LIMIT 1");
$stmt->bind_param("s", $username);
$stmt->execute();
$stmt->store_result();
$stmt->bind_result($subject, $score, $total, $percentage);
$stmt->fetch();
$stmt->close();

// Fetch all answers for review
$answers_query = "
    SELECT q.question, q.option1, q.option2, q.correct_option, sa.selected_option
    FROM student_answers sa
    JOIN questions q ON sa.question_id = q.id
    WHERE sa.username = ?
";
$stmt = $conn->prepare($answers_query);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
$answers = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exam Result</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="result-container">
        <h2>Exam Result - <?php echo $subject; ?></h2>
        <p><strong>Score:</strong> <?php echo $score; ?> / <?php echo $total; ?></p>
        <p><strong>Percentage:</strong> <?php echo round($percentage, 2); ?>%</p>

        <h3>Review Answers</h3>
        <?php foreach ($answers as $index => $answer): ?>
            <div class="review-question">
                <p><strong>Q<?php echo $index + 1; ?>:</strong> <?php echo $answer['question']; ?></p>
                <p><strong>Your Answer:</strong> <?php echo ($answer['selected_option'] == 1) ? $answer['option1'] : $answer['option2']; ?></p>
                <p style="color: <?php echo ($answer['selected_option'] == $answer['correct_option']) ? 'green' : 'red'; ?>">
                    <strong>Correct Answer:</strong> <?php echo ($answer['correct_option'] == 1) ? $answer['option1'] : $answer['option2']; ?>
                </p>
            </div>
        <?php endforeach; ?>

        <a href="student_dashboard.php">Back to Dashboard</a>
    </div>
</body>
</html>
