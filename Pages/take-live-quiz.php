<?php
include '../config/db.php';
redirectStudent();

$student_id = $_SESSION['student_id'];
$live_quiz_id = intval($_GET['live_quiz_id'] ?? 0);

if ($live_quiz_id == 0) {
    header("Location: student-dashboard.php");
    exit();
}

$stmt = $conn->prepare("SELECT * FROM live_quizzes WHERE id = ?");
$stmt->bind_param("i", $live_quiz_id);
$stmt->execute();
$quiz = $stmt->get_result()->fetch_assoc();

if (!$quiz || $quiz['status'] != 'started') {
    header("Location: student-dashboard.php");
    exit();
}

$check_result = $conn->prepare("SELECT id FROM live_results WHERE live_quiz_id = ? AND student_id = ?");
$check_result->bind_param("ii", $live_quiz_id, $student_id);
$check_result->execute();

if ($check_result->get_result()->num_rows > 0) {
    header("Location: live-quiz-result.php?live_quiz_id=" . $live_quiz_id);
    exit();
}

$questions_stmt = $conn->prepare("SELECT * FROM live_questions WHERE live_quiz_id = ?");
$questions_stmt->bind_param("i", $live_quiz_id);
$questions_stmt->execute();
$questions_result = $questions_stmt->get_result();

$all_questions = [];
while ($row = $questions_result->fetch_assoc()) {
    $all_questions[] = $row;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $answers = $_POST['answers'] ?? [];
    $auto_submit = isset($_POST['security_violation']) ? 1 : 0;

    $score = 0;
    $attempted = count($answers);
    $incorrect_answers = 0;
    $total_marks = 0;

    foreach ($all_questions as $q) {
        if (isset($answers[$q['id']])) {
            if ($answers[$q['id']] == $q['correct_answer']) {
                $score++;
                $total_marks += $quiz['correct_marks'];
            } else {
                $incorrect_answers++;
                $total_marks += $quiz['incorrect_marks'];
            }
        }
    }

    $student_name = $_SESSION['student_name'];
    $student_email = $_SESSION['student_email'];
    $total_questions = count($all_questions);
    $positive_score = $score * $quiz['correct_marks'];

    $insert = $conn->prepare("INSERT INTO live_results (live_quiz_id, student_id, student_name, student_email, quiz_name, score, attempted, incorrect_answers, total_questions, total_marks, positive_score, is_auto_submitted) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    $insert->bind_param(
        "iisssiiiiddi",
        $live_quiz_id,
        $student_id,
        $student_name,
        $student_email,
        $quiz['quiz_name'],
        $score,
        $attempted,
        $incorrect_answers,
        $total_questions,
        $total_marks,
        $positive_score,
        $auto_submit
    );

    $insert->execute();

    header("Location: live-quiz-result.php?live_quiz_id=" . $live_quiz_id);
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Take Live Quiz</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div id="securityWarning" class="warning-modal hidden">
    <div class="warning-modal-content">
        <h3>Security Warning!</h3>
        <p id="securityMessage"></p>
    </div>
</div>

<div id="startWarning" class="warning-modal">
    <div class="warning-modal-content">
        <h3>Before You Start</h3>
        <p>Do not switch tabs or refresh during the quiz.</p>

        <ul style="text-align:left;">
            <li>Tab switch = Auto Submit</li>
            <li>Timer end = Auto Submit</li>
        </ul>

        <button id="acceptWarningBtn" class="btn btn-primary btn-block">
            I Understand - Start Quiz
        </button>
    </div>
</div>

<div class="main-content">
    <div class="container">

        <div class="quiz-header">
            <div class="quiz-info">
                <h2><?php echo htmlspecialchars($quiz['quiz_name']); ?></h2>
            </div>

            <div class="quiz-timer">
                <span>Time:</span>
                <div id="timerDisplay" class="timer-display">00:00</div>
            </div>
        </div>

        <form id="quizForm" method="POST">

            <div class="quiz-form">
                <?php $q_num = 1; ?>

                <?php foreach ($all_questions as $q): ?>
                    <div class="question-container">

                        <div class="question-text">
                            <span class="question-number">
                                <?php echo $q_num++; ?>
                            </span>

                            <?php echo htmlspecialchars($q['question']); ?>
                        </div>

                        <div class="options-container">
                            <label>
                                <input type="radio" name="answers[<?php echo $q['id']; ?>]" value="option1">
                                <span><?php echo htmlspecialchars($q['option1']); ?></span>
                            </label>

                            <label>
                                <input type="radio" name="answers[<?php echo $q['id']; ?>]" value="option2">
                                <span><?php echo htmlspecialchars($q['option2']); ?></span>
                            </label>

                            <label>
                                <input type="radio" name="answers[<?php echo $q['id']; ?>]" value="option3">
                                <span><?php echo htmlspecialchars($q['option3']); ?></span>
                            </label>

                            <label>
                                <input type="radio" name="answers[<?php echo $q['id']; ?>]" value="option4">
                                <span><?php echo htmlspecialchars($q['option4']); ?></span>
                            </label>
                        </div>

                    </div>
                <?php endforeach; ?>

                <div class="quiz-submit-area">
                    <button type="button" class="btn btn-success" onclick="submitQuizManual()">
                        Submit Live Quiz
                    </button>
                </div>
            </div>

        </form>
    </div>
</div>

<script src="../js/timer.js"></script>
<script src="../js/quiz-security.js"></script>

<script>
var quizId = <?php echo intval($live_quiz_id); ?>;
var duration = <?php echo intval($quiz['timer_duration']); ?>;

setCurrentQuizId(quizId);

document.getElementById("acceptWarningBtn").onclick = function () {
    document.getElementById("startWarning").style.display = "none";
    initializeQuizSecurity();
    initializeTimer(duration, "quizForm");
};
</script>

</body>
</html>