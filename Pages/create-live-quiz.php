<?php
include '../config/db.php';
redirectTeacher();

$teacher_id = $_SESSION['teacher_id'];
$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $quiz_name = trim($_POST['quiz_name']);
    $quiz_code = trim($_POST['quiz_code']);
    $timer_duration = intval($_POST['timer_duration']);
    $required_students = intval($_POST['required_students']);
    $negative_marking = isset($_POST['negative_marking']) ? 1 : 0;
    $correct_marks = floatval($_POST['correct_marks']);
    $incorrect_marks = floatval($_POST['incorrect_marks']);

    $check = $conn->prepare("SELECT id FROM live_quizzes WHERE quiz_code = ?");
    $check->bind_param("s", $quiz_code);
    $check->execute();

    if ($check->get_result()->num_rows > 0) {
        $message = "Quiz code already exists";
    } else {
        $stmt = $conn->prepare("INSERT INTO live_quizzes (quiz_name, quiz_code, timer_duration, teacher_id, required_students, negative_marking, correct_marks, incorrect_marks) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssiiiidd", $quiz_name, $quiz_code, $timer_duration, $teacher_id, $required_students, $negative_marking, $correct_marks, $incorrect_marks);

        if ($stmt->execute()) {
            $live_quiz_id = $stmt->insert_id;
            header("Location: add-live-questions.php?live_quiz_id=" . $live_quiz_id);
            exit();
        } else {
            $message = "Error creating live quiz";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Live Quiz</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="main-content">
    <div class="container">
        <div class="form-container form-container_large">

            <div class="form-header">
                <h2>Create Live Quiz</h2>
                <p>Students will join using quiz code</p>
            </div>

            <?php if ($message != ""): ?>
                <div class="alert alert-error">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>

            <form method="POST">

                <div class="form-group">
                    <label>Quiz Name</label>
                    <input type="text" name="quiz_name" required>
                </div>

                <div class="form-group">
                    <label>Quiz Code</label>
                    <input type="text" name="quiz_code" required>
                </div>

                <div class="form-group">
                    <label>Timer Duration (seconds)</label>
                    <input type="number" name="timer_duration" required>
                </div>

                <div class="form-group">
                    <label>Required Students</label>
                    <input type="number" name="required_students" required>
                </div>

                <div class="form-group">
                    <label>
                        <input type="checkbox" name="negative_marking">
                        Enable Negative Marking
                    </label>
                </div>

                <div class="form-group">
                    <label>Correct Answer Marks</label>
                    <input type="number" step="0.01" name="correct_marks" value="1">
                </div>

                <div class="form-group">
                    <label>Incorrect Answer Marks</label>
                    <input type="number" step="0.01" name="incorrect_marks" value="0">
                </div>

                <button type="submit" class="btn btn-primary btn-block">
                    Create Live Quiz
                </button>

            </form>

        </div>
    </div>
</div>

</body>
</html>