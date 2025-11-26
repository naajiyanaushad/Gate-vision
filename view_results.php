<?php
session_start();
include 'db.php';

if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'teacher') {
    header("Location: index.html");
    exit();
}

// Fetch all student results
$query = "SELECT id, username, subject, score, total, percentage FROM results ORDER BY id DESC";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Results</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="results-container">
        <h2>Student Exam Results</h2>

        <table border="1">
            <thead>
                <tr>
                    <th>Student</th>
                    <th>Subject</th>
                    <th>Score</th>
                    <th>Total</th>
                    <th>Percentage</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['username']; ?></td>
                    <td><?php echo $row['subject']; ?></td>
                    <td><?php echo $row['score']; ?></td>
                    <td><?php echo $row['total']; ?></td>
                    <td><?php echo round($row['percentage'], 2); ?>%</td>
                    <td>
                        <a href="view_student_answers.php?student=<?php echo $row['username']; ?>&subject=<?php echo $row['subject']; ?>">View Answers</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <a href="teacher_dashboard.php">Back to Dashboard</a>
    </div>
</body>
</html>
