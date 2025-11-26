<?php
session_start();
include 'db.php';

if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'teacher') {
    header("Location: index.html");
    exit();
}

$student = $_GET['student'];
$subject = $_GET['subject'];

// Fetch student answers for the selected subject
$query = "
    SELECT q.question, q.option1, q.option2, q.correct_option, sa.selected_option
    FROM student_answers sa
    JOIN questions q ON sa.question_id = q.id
    WHERE sa.username = ? AND q.subject = ?
";
$stmt = $conn->prepare($query);
$stmt->bind_param("ss", $student, $subject);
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
    <title>Student Answers</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="answers-container">
        <h2>Student Answers - <?php echo $student; ?> (<?php echo $subject; ?>)</h2>

        <?php foreach ($answers as $index => $answer): ?>
            <div class="review-question">
                <p><strong>Q<?php echo $index + 1; ?>:</strong> <?php echo $answer['question']; ?></p>
                <p><strong>Your Answer:</strong> <?php echo ($answer['selected_option'] == 1) ? $answer['option1'] : $answer['option2']; ?></p>
                <p style="color: <?php echo ($answer['selected_option'] == $answer['correct_option']) ? 'green' : 'red'; ?>">
                    <strong>Correct Answer:</strong> <?php echo ($answer['correct_option'] == 1) ? $answer['option1'] : $answer['option2']; ?>
                </p>
            </div>
        <?php endforeach; ?>

        <a href="view_results.php">Back to Results</a>
    </div>
</body>
</html>
