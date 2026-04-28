<?php
include '../config/db.php';
redirectTeacher();

$live_quiz_id = intval($_GET['live_quiz_id'] ?? 0);

if ($live_quiz_id == 0) {
    header("Location: teacher-dashboard.php");
    exit();
}

$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $question = trim($_POST['question']);
    $option1 = trim($_POST['option1']);
    $option2 = trim($_POST['option2']);
    $option3 = trim($_POST['option3']);
    $option4 = trim($_POST['option4']);
    $correct_answer = $_POST['correct_answer'];

    $stmt = $conn->prepare("INSERT INTO live_questions (live_quiz_id, question, option1, option2, option3, option4, correct_answer) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("issssss", $live_quiz_id, $question, $option1, $option2, $option3, $option4, $correct_answer);

    if ($stmt->execute()) {
        $message = "Question added successfully";
    } else {
        $message = "Error adding question";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Live Questions</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="main-content">
    <div class="container">
        <div class="form-container form-container_large">

            <div class="form-header">
                <h2>Add Live Quiz Questions</h2>
                <p>Add all questions for the live quiz</p>
            </div>

            <?php if ($message != ""): ?>
                <div class="alert alert-success">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>

            <form method="POST">

                <div class="form-group">
                    <label>Question</label>
                    <textarea name="question" required></textarea>
                </div>

                <div class="form-group">
                    <label>Option 1</label>
                    <input type="text" name="option1" required>
                </div>

                <div class="form-group">
                    <label>Option 2</label>
                    <input type="text" name="option2" required>
                </div>

                <div class="form-group">
                    <label>Option 3</label>
                    <input type="text" name="option3" required>
                </div>

                <div class="form-group">
                    <label>Option 4</label>
                    <input type="text" name="option4" required>
                </div>

                <div class="form-group">
                    <label>Correct Answer</label>
                    <select name="correct_answer" required>
                        <option value="option1">Option 1</option>
                        <option value="option2">Option 2</option>
                        <option value="option3">Option 3</option>
                        <option value="option4">Option 4</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">
                    Add Question
                </button>

                <a href="start-live-quiz.php?live_quiz_id=<?php echo $live_quiz_id; ?>" class="btn btn-success">
                    Finish & Go to Live Quiz Control
                </a>

            </form>

        </div>
    </div>
</div>

</body>
</html>