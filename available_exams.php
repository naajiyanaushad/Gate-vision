<?php
session_start();
include 'db.php';

if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'student') {
    header("Location: index.html");
    exit();
}

// Get today's date and time
$current_date = date("Y-m-d");
$current_time = date("H:i:s");

// Fetch only active exams
$query = "SELECT * FROM exams WHERE exam_date = ? AND start_time <= ? AND end_time >= ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("sss", $current_date, $current_time, $current_time);
$stmt->execute();
$result = $stmt->get_result();
$exams = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Available Exams</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="exam-container">
        <h2>Available Exams</h2>
        <?php if (count($exams) > 0): ?>
            <table border="1">
                <thead>
                    <tr>
                        <th>Department</th>
                        <th>Subject</th>
                        <th>Exam Date</th>
                        <th>Start Time</th>
                        <th>End Time</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($exams as $exam): ?>
                    <tr>
                        <td><?php echo $exam['department']; ?></td>
                        <td><?php echo $exam['subject']; ?></td>
                        <td><?php echo $exam['exam_date']; ?></td>
                        <td><?php echo $exam['start_time']; ?></td>
                        <td><?php echo $exam['end_time']; ?></td>
                        <td>
                            <a href="exam_page.php?subject=<?php echo urlencode($exam['subject']); ?>">Start Exam</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No active exams right now.</p>
        <?php endif; ?>

        <a href="student_dashboard.php">Back to Dashboard</a>
    </div>
</body>
</html>
