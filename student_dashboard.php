<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'student') {
    header("Location: index.php");
    exit();
}
include 'db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exam Selection</title>
    <link rel="stylesheet" href="styles.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f4f7f6;
            margin: 0;
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .selection-container {
            background-color: white;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            padding: 30px;
            width: 100%;
            max-width: 500px;
        }

        .selection-container h2 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            color: #34495e;
        }

        .form-group select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 6px;
        }

        .form-group button {
            width: 100%;
            padding: 10px;
            background-color: #3498db;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .form-group button:hover {
            background-color: #2980b9;
        }

        .form-group button:disabled {
            background-color: #bdc3c7;
            cursor: not-allowed;
        }

        #examList {
            margin-top: 20px;
        }

        .exam-item {
            background-color: #f8f9fa;
            border: 1px solid #ddd;
            border-radius: 6px;
            padding: 15px;
            margin-bottom: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .exam-item-details {
            flex-grow: 1;
        }

        .exam-item-action {
            margin-left: 10px;
        }
    </style>
</head>
<body>
    <div class="selection-container">
        <h2>Exam Selection</h2>

        <div class="form-group">
            <label for="departmentSelect">Select Department</label>
            <select id="departmentSelect" required>
                <option value="">Select Department</option>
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

        <div class="form-group">
            <label for="subjectSelect">Select Subject</label>
            <select id="subjectSelect" required disabled>
                <option value="">Select Subject</option>
            </select>
        </div>

        <div class="form-group">
            <button id="findExamsBtn" disabled>Find Exams</button>
        </div>

        <div id="examList">
            <!-- Exams will be dynamically populated here -->
        </div>
    </div>

    <script>
    $(document).ready(function() {
        // Subject mapping based on departments
        const subjectMap = {
            'CSE': ['Algorithms', 'Data Structures', 'DBMS', 'Computer Networks'],
            'ME': ['Thermodynamics', 'Machine Design', 'Fluid Mechanics'],
            'CE': ['Structural Analysis', 'Geotechnical Engineering', 'Transportation Engineering'],
            'EEE': ['Electrical Circuits', 'Power Systems', 'Control Systems'],
            'EC': ['Digital Electronics', 'Communication Systems', 'Microprocessors'],
            'MR': ['Marine Engineering', 'Naval Architecture', 'Ocean Systems'],
            'CyberSecurity': ['Network Security', 'Cryptography', 'Ethical Hacking'],
            'AI': ['Machine Learning', 'Deep Learning', 'Natural Language Processing']
        };

        // Populate subjects when department is selected
        $('#departmentSelect').on('change', function() {
            const department = $(this).val();
            const $subjectSelect = $('#subjectSelect');
            
            $subjectSelect.empty().append('<option value="">Select Subject</option>');
            
            if (department) {
                subjectMap[department].forEach(subject => {
                    $subjectSelect.append(`<option value="${subject}">${subject}</option>`);
                });
                $subjectSelect.prop('disabled', false);
                $('#findExamsBtn').prop('disabled', true);
            } else {
                $subjectSelect.prop('disabled', true);
                $('#findExamsBtn').prop('disabled', true);
            }
        });

        // Enable find exams button when subject is selected
        $('#subjectSelect').on('change', function() {
            $('#findExamsBtn').prop('disabled', !$(this).val());
        });

        // Find available exams
        $('#findExamsBtn').on('click', function() {
            const department = $('#departmentSelect').val();
            const subject = $('#subjectSelect').val();

            $.ajax({
                url: 'fetch_exams.php',
                type: 'GET',
                data: { 
                    department: department, 
                    subject: subject 
                },
                success: function(response) {
                    const exams = JSON.parse(response);
                    const $examList = $('#examList');
                    $examList.empty();

                    if (exams.length === 0) {
                        $examList.html('<p>No exams available for this department and subject.</p>');
                        return;
                    }

                    exams.forEach(exam => {
                        const examItem = `
                            <div class="exam-item">
                                <div class="exam-item-details">
                                    <strong>${exam.exam_name}</strong>
                                    <p>Date: ${exam.exam_date} | Duration: ${exam.duration} minutes</p>
                                </div>
                                <div class="exam-item-action">
                                    <button onclick="startExam(${exam.id})">Start Exam</button>
                                </div>
                            </div>
                        `;
                        $examList.append(examItem);
                    });
                }
            });
        });

        // Start exam function
        window.startExam = function(examId) {
            // Redirect to exam page with exam ID
            window.location.href = `exam.php?exam_id=${examId}`;
        };
    });
    </script>
</body>
</html>