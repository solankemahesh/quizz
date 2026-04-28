<?php
include '../config/db.php';
redirectStudent();

// Prevent caching
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: Sat, 26 Jul 1997 05:00:00 GMT");

$quiz_id = intval($_GET['quiz_id'] ?? 0);
if ($quiz_id == 0) {
    header("Location: student-dashboard.php");
    exit();
}

$stmt = $conn->prepare("SELECT * FROM quizzes WHERE id = ?");
$stmt->bind_param("i", $quiz_id);
$stmt->execute();
$quiz = $stmt->get_result()->fetch_assoc();

if (!$quiz) {
    header("Location: student-dashboard.php");
    exit();
}

$negative_marking = $quiz['negative_marking'] ?? 0;
$correct_marks = $quiz['correct_marks'] ?? 1.00;
$incorrect_marks = $quiz['incorrect_marks'] ?? 0.00;

$student_id = $_SESSION['student_id'];
$check = $conn->prepare("SELECT id FROM results WHERE student_id = ? AND quiz_name = ?");
$check->bind_param("is", $student_id, $quiz['quiz_name']);
$check->execute();
if ($check->get_result()->num_rows > 0) {
    header("Location: student-dashboard.php");
    exit();
}

$questions = $conn->prepare("SELECT * FROM questions WHERE quiz_id = ?");
$questions->bind_param("i", $quiz_id);
$questions->execute();
$questions_result = $questions->get_result();
$all_questions = [];
while ($row = $questions_result->fetch_assoc()) {
    $all_questions[] = $row;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $answers = $_POST['answers'] ?? [];
    $auto_submit = (isset($_POST['security_violation']) || isset($_POST['auto_submit'])) ? 1 : 0;
    $score = 0;
    $total_marks = 0;
    $attempted = count($answers);
    $incorrect_answers = 0;

    foreach ($all_questions as $q) {
        if (isset($answers[$q['id']])) {
            if ($answers[$q['id']] === $q['correct_answer']) {
                $score++;
                $total_marks += $correct_marks;
            } else {
                $incorrect_answers++;
                $total_marks += $incorrect_marks;
            }
        }
    }

    $sname = $_SESSION['student_name'];
    $semail = $_SESSION['student_email'];
    $qname = $quiz['quiz_name'];
    $total_q = count($all_questions);
    $positive_score = $score * $correct_marks;

    $stmt = $conn->prepare("INSERT INTO results (student_id, student_name, student_email, quiz_name, quiz_id, score, attempted, incorrect_answers, total_questions, total_marks, positive_score, is_auto_submitted) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("isssiiiiddi", $student_id, $sname, $semail, $qname, $quiz_id, $score, $attempted, $incorrect_answers, $total_q, $total_marks, $positive_score, $auto_submit);
    $stmt->execute();

    header("Location: quiz-result.php?score=$score&total=" . $total_q . "&marks=$total_marks&quiz=" . urlencode($quiz['quiz_name']));
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Take Quiz - QuizMaster</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div id="securityWarning" class="warning-modal hidden">
        <div class="warning-modal-content">
            <i class="fas fa-exclamation-triangle"></i>
            <h3>Security Warning!</h3>
            <p id="securityMessage"></p>
        </div>
    </div>

    <div id="startWarning" class="warning-modal">
        <div class="warning-modal-content">
            <i class="fas fa-exclamation-circle"></i>
            <h3>Before You Start</h3>
            <p>Do not switch tabs or refresh during the quiz.</p>
            <ul style="text-align: left; margin: 1rem 0; padding-left: 1.5rem;">
                <li>Tab switch auto-submits quiz</li>
                <li>Timer auto-submits when ends</li>
            </ul>
            <?php if ($negative_marking): ?>
            <div style="background: #fff3cd; border: 1px solid #ffc107; border-radius: 8px; padding: 1rem; margin: 1rem 0;">
                <h4 style="color: #856404; margin-bottom: 0.5rem;"><i class="fas fa-exclamation-triangle"></i> Negative Marking Enabled</h4>
                <p style="color: #856404; margin: 0;"><strong>Correct:</strong> +<?php echo $correct_marks; ?> marks</p>
                <p style="color: #856404; margin: 0;"><strong>Incorrect:</strong> <?php echo $incorrect_marks; ?> marks</p>
            </div>
            <?php endif; ?>
            <button id="acceptWarningBtn" class="btn btn-primary btn-block">
                <i class="fas fa-play"></i> I Understand - Start Quiz
            </button>
        </div>
    </div>

    <div class="page-wrapper">
        <nav class="navbar">
            <div class="container">
                <a href="../home.php" class="logo">
                    <i class="fas fa-graduation-cap"></i> QuizMaster
                </a>
            </div>
        </nav>

        <div class="main-content">
            <div class="container">
                <div class="quiz-header">
                    <div class="quiz-info">
                        <h2><i class="fas fa-book"></i> <?php echo $quiz['quiz_name']; ?></h2>
                        <p><?php echo count($all_questions); ?> Questions</p>
                    </div>
                    <div class="quiz-timer">
                        <span>Time:</span>
                        <div id="timerDisplay" class="timer-display">00:00</div>
                    </div>
                </div>

                <form id="quizForm" method="POST">
                    <div class="quiz-form">
                        <?php $q_num = 1; foreach ($all_questions as $q): ?>
                            <div class="question-container">
                                <div class="question-text">
                                    <span class="question-number"><?php echo $q_num++; ?></span>
                                    <?php echo $q['question']; ?>
                                </div>
                                <div class="options-container">
                                    <label><input type="radio" name="answers[<?php echo $q['id']; ?>]" value="option1"><span><?php echo $q['option1']; ?></span></label>
                                    <label><input type="radio" name="answers[<?php echo $q['id']; ?>]" value="option2"><span><?php echo $q['option2']; ?></span></label>
                                    <label><input type="radio" name="answers[<?php echo $q['id']; ?>]" value="option3"><span><?php echo $q['option3']; ?></span></label>
                                    <label><input type="radio" name="answers[<?php echo $q['id']; ?>]" value="option4"><span><?php echo $q['option4']; ?></span></label>
                                </div>
                            </div>
                        <?php endforeach; ?>
                        <div class="quiz-submit-area">
                            <button type="button" class="btn btn-success" onclick="submitQuizManual()">
                                <i class="fas fa-check"></i> Submit Quiz
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="../js/timer.js"></script>
    <script src="../js/quiz-security.js"></script>
    <script>
        var quizId = <?php echo intval($quiz['id']); ?>;
        var duration = <?php echo intval($quiz['timer_duration']); ?>;
        setCurrentQuizId(quizId);

        document.getElementById('acceptWarningBtn').onclick = function() {
            document.getElementById('startWarning').style.display = 'none';
            initializeQuizSecurity();
            initializeTimer(duration, 'quizForm');
        };
    </script>
</body>
</html>
