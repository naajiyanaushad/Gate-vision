<?php
session_start();
include 'db.php';

if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'teacher') {
    header("Location: index.html");
    exit();
}

// Fetch all questions from the database
$query = "SELECT * FROM questions ORDER BY department, subject";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Questions</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="questions-container">
        <h2>Manage Questions</h2>

        <h3>Add New Question</h3>
        <form action="add_question.php" method="POST">
            <label>Department:</label>
            <select name="department" required>
                <option value="CSE">CSE</option>
                <option value="Mechanical Engineering">Mechanical Engineering</option>
                <option value="Civil Engineering">Civil Engineering</option>
                <option value="EEE">EEE</option>
                <option value="EC">EC</option>
                <option value="MR">MR</option>
                <option value="Cyber Security">Cyber Security</option>
                <option value="AI & Robotics">AI & Robotics</option>
            </select>

            <label>Subject:</label>
            <input type="text" name="subject" required>

            <label>Question:</label>
            <textarea name="question" required></textarea>

            <label>Option 1:</label>
            <input type="text" name="option1" required>

            <label>Option 2:</label>
            <input type="text" name="option2" required>

            <label>Correct Answer:</label>
            <select name="correct_option" required>
                <option value="1">Option 1</option>
                <option value="2">Option 2</option>
            </select>

            <button type="submit">Add Question</button>
        </form>

        <h3>Existing Questions</h3>
        <table border="1">
            <thead>
                <tr>
                    <th>Department</th>
                    <th>Subject</th>
                    <th>Question</th>
                    <th>Option 1</th>
                    <th>Option 2</th>
                    <th>Correct Answer</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['department']; ?></td>
                    <td><?php echo $row['subject']; ?></td>
                    <td><?php echo $row['question']; ?></td>
                    <td><?php echo $row['option1']; ?></td>
                    <td><?php echo $row['option2']; ?></td>
                    <td><?php echo ($row['correct_option'] == 1) ? $row['option1'] : $row['option2']; ?></td>
                    <td>
                        <a href="delete_question.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure?')">Delete</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <a href="teacher_dashboard.php">Back to Dashboard</a>
    </div>
</body>
</html>
