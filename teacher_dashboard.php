<?php
session_start(); // Ensure session is started
?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/dist/css/bootstrap-icons.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body {
            background-color: #f4f6f7;
        }

        .dashboard-container {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 250px;
            background-color: #2c3e50;
            padding: 20px;
            color: white;
        }

        .main-content {
            flex-grow: 1;
            padding: 30px;
        }

        .table-section {
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            padding: 20px;
            margin-top: 20px;
        }

        .btn-add {
            margin-bottom: 15px;
        }

        .sidebar h2 {
            font-size: 22px;
            font-weight: bold;
            margin-bottom: 30px;
            text-align: center;
            letter-spacing: 1px;
            padding: 10px;
            border-bottom: 2px solid #fff;
            /* Underline effect */
        }

        /* Navigation Links */
        .sidebar .nav-link {
            font-size: 18px;
            color: #fff;
            text-decoration: none;
            padding: 12px 15px;
            width: 100%;
            text-align: center;
            border-radius: 5px;
            transition: all 0.3s ease;
        }

        /* Hover Effects */
        .sidebar .nav-link:hover {
            background-color: #ff4b5c;
            /* Red hover effect */
            color: white;
            transform: scale(1.05);
        }

        /* Responsive Sidebar for Smaller Screens */
        @media (max-width: 768px) {
            .sidebar {
                width: 200px;
            }

            .sidebar h2 {
                font-size: 20px;
            }

            .sidebar .nav-link {
                font-size: 16px;
                padding: 10px;
            }
        }
    </style>
</head>

<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <div class="sidebar">
            <nav class="nav flex-column">
                <h2 class="nav-link text-white">Gate Vision</h2>
                <!-- <a class="nav-link" href="#exams-section">Exams</a>
                <a class="nav-link" href="#questions-section">Questions</a>
                <a class="nav-link" href="#results-section">Results</a> -->
                <a class="nav-link" href="logout.php">Logout</a>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <h2 class="mb-4">Welcome, <?php echo htmlspecialchars($_SESSION['username'] ?? 'Teacher'); ?>!</h2>

            <!-- Exams Section -->
            <div id="exams-section" class="table-section">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4>Exams</h4>
                    <button class="btn btn-primary btn-add" data-bs-toggle="modal" data-bs-target="#examModal">
                        <i class="bi bi-plus-circle me-2"></i>Add New Exam
                    </button>
                </div>
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Exam Name</th>
                            <th>Department</th>
                            <th>Subject</th>
                            <th>Exam Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="examsTableBody">
                        <?php
                        include 'db.php';
                        $query = "SELECT * FROM exams ORDER BY id DESC";
                        $result = mysqli_query($conn, $query);
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo "<tr>";
                            echo "<td>" . htmlspecialchars($row['id']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['exam_name']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['department']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['subject']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['exam_date']) . "</td>";
                            echo "<td>
                                <button class='btn btn-sm btn-info me-2' onclick='editExam(" . $row['id'] . ")'>
                                    Edit
                                </button>
                                <button class='btn btn-sm btn-danger' onclick='deleteExam(" . $row['id'] . ")'>
                                    Delete
                                </button>
                            </td>";
                            echo "</tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>

            <!-- Questions Section -->
            <div id="questions-section" class="table-section">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4>Questions</h4>
                    <button class="btn btn-primary btn-add" data-bs-toggle="modal" data-bs-target="#questionModal">
                        <i class="bi bi-plus-circle me-2"></i>Add New Question
                    </button>
                </div>
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Exam</th>
                            <th>Question Text</th>
                            <th>Options</th>
                            <th>Correct Option</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="questionsTableBody">
                        <?php
                        $query = "SELECT q.*, e.exam_name 
                                  FROM questions q 
                                  JOIN exams e ON q.exam_id = e.id 
                                  ORDER BY q.id DESC";
                        $result = mysqli_query($conn, $query);
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo "<tr>";
                            echo "<td>" . htmlspecialchars($row['id']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['exam_name']) . "</td>";
                            echo "<td>" . htmlspecialchars(substr($row['question_text'], 0, 50)) . "...</td>";
                            echo "<td>
                                A: " . htmlspecialchars($row['option_a']) . "<br>
                                B: " . htmlspecialchars($row['option_b']) . "<br>
                                C: " . htmlspecialchars($row['option_c']) . "<br>
                                D: " . htmlspecialchars($row['option_d']) . "
                            </td>";
                            echo "<td>" . htmlspecialchars($row['correct_option']) . "</td>";
                            echo "<td>
                                <button class='btn btn-sm btn-info me-2' onclick='editQuestion(" . $row['id'] . ")'>
                                    Edit
                                </button>
                                <button class='btn btn-sm btn-danger' onclick='deleteQuestion(" . $row['id'] . ")'>
                                    Delete
                                </button>
                            </td>";
                            echo "</tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <!-- Exam Modal -->
    <div class="modal fade" id="examModal" tabindex="-1" aria-labelledby="examModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="examModalLabel">Add New Exam</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="examForm">
                        <div class="mb-3">
                            <label for="examName" class="form-label">Exam Name</label>
                            <input type="text" class="form-control" id="examName" name="exam_name" required>
                        </div>
                        <div class="mb-3">
                            <label for="department" class="form-label">Department</label>
                            <select class="form-select" id="department" name="department" required>
                                <option value="CSE">Computer Science</option>
                                <option value="ME">Mechanical</option>
                                <option value="CE">Civil</option>
                                <option value="EEE">Electrical</option>
                                <option value="EC">Electronics</option>
                                <option value="MR">Marine</option>
                                <option value="CyberSecurity">Cyber Security</option>
                                <option value="AI">Artificial Intelligence</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="subject" class="form-label">Subject</label>
                            <select class="form-select" id="subject" name="subject" required>
                                <option value="Algorithms">Algorithms</option>
                                <option value="Data Structures">Data Structures</option>
                                <option value="DBMS">DBMS</option>
                                <option value="Networks">Computer Networks</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="examDate" class="form-label">Exam Date</label>
                            <input type="date" class="form-control" id="examDate" name="exam_date" required>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" id="saveExamBtn">Save Exam</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Question Modal -->
    <div class="modal fade" id="questionModal" tabindex="-1" aria-labelledby="questionModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="questionModalLabel">Add New Question</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="questionForm">
                        <div class="mb-3">
                            <label for="examSelect" class="form-label">Select Exam</label>
                            <select class="form-select" id="examSelect" name="exam_id" required>
                                <?php
                                $query = "SELECT id, exam_name FROM exams";
                                $result = mysqli_query($conn, $query);
                                while ($row = mysqli_fetch_assoc($result)) {
                                    echo "<option value='" . $row['id'] . "'>" . htmlspecialchars($row['exam_name']) . "</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="questionText" class="form-label">Question Text</label>
                            <textarea class="form-control" id="questionText" name="question_text" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="optionA" class="form-label">Option A</label>
                            <input type="text" class="form-control" id="optionA" name="option_a" required>
                        </div>
                        <div class="mb-3">
                            <label for="optionB" class="form-label">Option B</label>
                            <input type="text" class="form-control" id="optionB" name="option_b" required>
                        </div>
                        <div class="mb-3">
                            <label for="optionC" class="form-label">Option C</label>
                            <input type="text" class="form-control" id="optionC" name="option_c" required>
                        </div>
                        <div class="mb-3">
                            <label for="optionD" class="form-label">Option D</label>
                            <input type="text" class="form-control" id="optionD" name="option_d" required>
                        </div>
                        <div class="mb-3">
                            <label for="correctOption" class="form-label">Correct Option</label>
                            <select class="form-select" id="correctOption" name="correct_option" required>
                                <option value="A">Option A</option>
                                <option value="B">Option B</option>
                                <option value="C">Option C</option>
                                <option value="D">Option D</option>
                            </select>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" id="saveQuestionBtn">Save Question</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        $(document).ready(function() {
            // Exam Form Submission
            $('#saveExamBtn').on('click', function() {
                let examName = $('#examName').val()?.trim() || "";
                let department = $('#department').val()?.trim() || "";
                let subject = $('#subject').val()?.trim() || "";
                let examDate = $('#examDate').val()?.trim() || "";

                // Validation: Ensure no fields are empty
                if (!examName || !department || !subject || !examDate) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Missing Fields',
                        text: 'Please fill in all required fields before submitting.'
                    });
                    return;
                }

                // Send data via AJAX
                $.ajax({
                    url: 'add_exam.php',
                    type: 'POST',
                    data: $('#examForm').serialize(),
                    success: function(response) {
                        console.log("Server response:", response);
                        try {
                            let result = typeof response === "string" ? JSON.parse(response) : response;

                            if (result.status === "error") {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: result.message
                                });
                            } else {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Success!',
                                    text: 'Exam added successfully!',
                                    timer: 2000,
                                    showConfirmButton: false
                                }).then(() => {
                                    // Append the new entry to the table (if you have one)
                                    $('#examsTableBody').prepend(`
                                <tr>
                                    <td>${result.id}</td>
                                    <td>${result.exam_name}</td>
                                    <td>${result.department}</td>
                                    <td>${result.subject}</td>
                                    <td>${result.exam_date}</td>
                                    <td>
                                        <button class='btn btn-sm btn-info me-2' onclick='editExam(${result.id})'>
                                            <i class='bi bi-pencil'></i>
                                        </button>
                                        <button class='btn btn-sm btn-danger' onclick='deleteExam(${result.id})'>
                                            <i class='bi bi-trash'></i>
                                        </button>
                                    </td>
                                </tr>
                            `);

                                    // Reset the form
                                    $('#examForm')[0].reset();
                                });
                            }
                        } catch (error) {
                            console.error("Invalid JSON response:", response);
                            Swal.fire({
                                icon: 'error',
                                title: 'Invalid Response',
                                text: 'Unexpected server response. Check console for details.'
                            });
                        }
                    },
                    error: function() {
                        Swal.fire({
                            icon: 'error',
                            title: 'Request Failed',
                            text: 'Failed to submit exam. Please try again.'
                        });
                    }
                });
            });





            // Question Form Submission
            $('#saveQuestionBtn').on('click', function() {
                let examId = $('#examSelect').val()?.trim() || "";
                let questionText = $('#questionText').val()?.trim() || "";
                let optionA = $('#optionA').val()?.trim() || "";
                let optionB = $('#optionB').val()?.trim() || "";
                let optionC = $('#optionC').val()?.trim() || "";
                let optionD = $('#optionD').val()?.trim() || "";
                let correctOption = $('#correctOption').val()?.trim().toUpperCase() || "";

                // Validation: Ensure no fields are empty
                if (!examId || !questionText || !optionA || !optionB || !optionC || !optionD || !correctOption) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Missing Fields',
                        text: 'Please fill in all fields before submitting.'
                    });
                    return;
                }

                // Ensure correctOption is A, B, C, or D
                if (!['A', 'B', 'C', 'D'].includes(correctOption)) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Invalid Correct Option',
                        text: 'Correct option must be A, B, C, or D.'
                    });
                    return;
                }

                // Send data via AJAX
                $.ajax({
                    url: 'add_question.php',
                    type: 'POST',
                    data: $('#questionForm').serialize(),
                    success: function(response) {
                        console.log("Server response:", response);
                        try {
                            let result = typeof response === "string" ? JSON.parse(response) : response;

                            if (result.status === "error") {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: result.message
                                });
                            } else {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Success!',
                                    text: 'Question added successfully!',
                                    timer: 2000,
                                    showConfirmButton: false
                                }).then(() => {
                                    // Append new question to table
                                    $('#questionsTableBody').prepend(`
                                <tr>
                                    <td>${result.id}</td>
                                    <td>${result.exam_name}</td>
                                    <td>${result.question_text.substring(0, 50)}...</td>
                                    <td>
                                        A: ${result.option_a}<br>
                                        B: ${result.option_b}<br>
                                        C: ${result.option_c}<br>
                                        D: ${result.option_d}
                                    </td>
                                    <td>${result.correct_option}</td>
                                    <td>
                                        <button class='btn btn-sm btn-info me-2' onclick='editQuestion(${result.id})'>
                                            <i class='bi bi-pencil'></i>
                                        </button>
                                        <button class='btn btn-sm btn-danger' onclick='deleteQuestion(${result.id})'>
                                            <i class='bi bi-trash'></i>
                                        </button>
                                    </td>
                                </tr>
                            `);

                                    // Reset the form
                                    $('#questionForm')[0].reset();
                                    $('#questionModal').modal('hide');
                                });
                            }
                        } catch (error) {
                            console.error("Invalid JSON response:", response);
                            Swal.fire({
                                icon: 'error',
                                title: 'Invalid Response',
                                text: 'Unexpected server response. Check console for details.'
                            });
                        }
                    },
                    error: function() {
                        Swal.fire({
                            icon: 'error',
                            title: 'Request Failed',
                            text: 'Failed to submit question. Please try again.'
                        });
                    }
                });
            });


        });
    </script>


    <script>
        function editExam(id) {
            Swal.fire({
                title: 'Edit Exam',
                text: 'Edit Exam functionality to be implemented for ID: ' + id,
                icon: 'info'
            });
        }

        function deleteExam(id) {
            Swal.fire({
                title: 'Are you sure?',
                text: 'You will not be able to recover this exam!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: 'delete_exam.php',
                        type: 'POST',
                        data: {
                            id: id
                        },
                        success: function(response) {
                            try {
                                let result = typeof response === "string" ? JSON.parse(response) : response;

                                if (result.status === "success") {
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Deleted!',
                                        text: 'Exam has been deleted.',
                                        timer: 2000,
                                        showConfirmButton: false
                                    }).then(() => {
                                        location.reload(); // Refresh page after success
                                    });
                                } else {
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Error!',
                                        text: result.message
                                    });
                                }
                            } catch (error) {
                                console.error("Invalid JSON response:", response);
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Invalid Response',
                                    text: 'Unexpected server response. Check console for details.'
                                });
                            }
                        },
                        error: function() {
                            Swal.fire({
                                icon: 'error',
                                title: 'Failed!',
                                text: 'Error deleting exam. Please try again.'
                            });
                        }
                    });
                }
            });
        }


        function editQuestion(id) {
            Swal.fire({
                title: 'Edit Question',
                text: 'Edit Question functionality to be implemented for ID: ' + id,
                icon: 'info'
            });
        }

        function deleteQuestion(id) {
            Swal.fire({
                title: 'Are you sure?',
                text: 'You will not be able to recover this question!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: 'delete_question.php',
                        type: 'POST',
                        data: {
                            id: id
                        },
                        success: function(response) {
                            try {
                                let result = typeof response === "string" ? JSON.parse(response) : response;

                                if (result.status === "success") {
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Deleted!',
                                        text: 'Question has been deleted.',
                                        timer: 2000,
                                        showConfirmButton: false
                                    }).then(() => {
                                        location.reload(); // Refresh page after success
                                    });
                                } else {
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Error!',
                                        text: result.message
                                    });
                                }
                            } catch (error) {
                                console.error("Invalid JSON response:", response);
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Invalid Response',
                                    text: 'Unexpected server response. Check console for details.'
                                });
                            }
                        },
                        error: function() {
                            Swal.fire({
                                icon: 'error',
                                title: 'Failed!',
                                text: 'Error deleting question. Please try again.'
                            });
                        }
                    });
                }
            });
        }
    </script>
</body>

</html>