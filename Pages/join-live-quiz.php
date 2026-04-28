<?php
include '../config/db.php';
redirectStudent();

$student_id = $_SESSION['student_id'];
$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $quiz_code = trim($_POST['quiz_code']);

    $check = $conn->prepare("SELECT * FROM live_quizzes WHERE quiz_code = ?");
    $check->bind_param("s", $quiz_code);
    $check->execute();
    $quiz = $check->get_result()->fetch_assoc();

    if (!$quiz) {
        $message = "Invalid Quiz Code";
    } else {
        $check_join = $conn->prepare("SELECT id FROM live_participants WHERE live_quiz_id = ? AND student_id = ?");
        $check_join->bind_param("ii", $quiz['id'], $student_id);
        $check_join->execute();

        if ($check_join->get_result()->num_rows == 0) {
            $join = $conn->prepare("INSERT INTO live_participants (live_quiz_id, student_id) VALUES (?, ?)");
            $join->bind_param("ii", $quiz['id'], $student_id);
            $join->execute();
        }

        header("Location: live-quiz-waiting.php?live_quiz_id=" . $quiz['id']);
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Join Live Quiz</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="main-content">
    <div class="container">
        <div class="form-container">

            <div class="form-header">
                <h2>Join Live Quiz</h2>
                <p>Enter quiz code provided by teacher</p>
            </div>

            <?php if ($message != ""): ?>
                <div class="alert alert-error">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>

            <form method="POST">

                <div class="form-group">
                    <label>Quiz Code</label>
                    <input type="text" name="quiz_code" required>
                </div>

                <button type="submit" class="btn btn-primary btn-block">
                    Join Live Quiz
                </button>

            </form>

        </div>
    </div>
</div>

</body>
</html>