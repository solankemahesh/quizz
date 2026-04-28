<?php
include '../config/db.php';
redirectTeacher();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $quiz_name = trim($_POST['quiz_name'] ?? '');
    $timer_duration = intval($_POST['timer_duration'] ?? 60);
    $negative_marking = isset($_POST['negative_marking']) ? 1 : 0;
    $correct_marks = floatval($_POST['correct_marks'] ?? 1.00);
    $incorrect_marks = floatval($_POST['incorrect_marks'] ?? 0.00);

    if (empty($quiz_name)) {
        $error = 'Please enter a quiz name';
    } elseif ($timer_duration < 10 || $timer_duration > 3600) {
        $error = 'Timer duration must be between 10 and 3600 seconds';
    } elseif ($correct_marks <= 0) {
        $error = 'Correct answer marks must be greater than 0';
    } elseif ($negative_marking && $incorrect_marks >= 0) {
        $error = 'Incorrect answer marks must be negative';
    } else {
        $stmt = $conn->prepare("INSERT INTO quizzes (quiz_name, timer_duration, teacher_id, negative_marking, correct_marks, incorrect_marks) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("siiidd", $quiz_name, $timer_duration, $_SESSION['teacher_id'], $negative_marking, $correct_marks, $incorrect_marks);
        
        if ($stmt->execute()) {
            header("Location: add-questions.php?quiz_id=" . $conn->insert_id);
            exit();
        } else {
            $error = 'Failed to create quiz';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Quiz - QuizMaster</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="page-wrapper">
        <nav class="navbar">
            <div class="container">
                <a href="../home.php" class="logo">QuizMaster</a>
                <div class="nav-links">
                    <a href="teacher-dashboard.php">Dashboard</a>
                    <a href="../logout.php">Logout</a>
                </div>
            </div>
        </nav>

        <div class="main-content">
            <div class="container">
                <div class="form-container">
                    <h2>Create New Quiz</h2>

                    <?php if ($error): ?>
                        <div class="alert alert-error"><?php echo $error; ?></div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="form-group">
                            <label>Quiz Name</label>
                            <input type="text" name="quiz_name" placeholder="Enter quiz name" required>
                        </div>

                        <div class="form-group">
                            <label>Timer Duration (seconds)</label>
                            <select name="timer_duration">
                                <option value="60" selected>60 seconds</option>
                                <option value="120">120 seconds</option>
                                <option value="300">300 seconds</option>
                                <option value="600">600 seconds</option>
                                <option value="900">900 seconds</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Correct Answer Marks</label>
                            <input type="number" name="correct_marks" value="1.00" step="0.25" min="0.25" required>
                        </div>

                        <div class="form-group">
                            <label>
                                <input type="checkbox" name="negative_marking" id="negative_marking" onchange="toggleMarks()">
                                Enable Negative Marking
                            </label>
                        </div>

                        <div class="form-group" id="incorrect_marks_group" style="display: none;">
                            <label>Incorrect Answer Marks (Negative)</label>
                            <input type="number" name="incorrect_marks" value="-0.25" step="0.25" max="0">
                        </div>

                        <button type="submit" class="btn btn-primary btn-block">Create Quiz</button>
                    </form>

                    <p><a href="teacher-dashboard.php">Back to Dashboard</a></p>
                </div>
            </div>
        </div>
    </div>

    <script>
        function toggleMarks() {
            document.getElementById('incorrect_marks_group').style.display = 
                document.getElementById('negative_marking').checked ? 'block' : 'none';
        }
    </script>
</body>
</html>
