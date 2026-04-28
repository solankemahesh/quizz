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

if (!$quiz) {
    header("Location: student-dashboard.php");
    exit();
}

$count_stmt = $conn->prepare("SELECT COUNT(*) as total FROM live_participants WHERE live_quiz_id = ?");
$count_stmt->bind_param("i", $live_quiz_id);
$count_stmt->execute();
$joined_students = $count_stmt->get_result()->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Waiting Room</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="main-content">
    <div class="container">
        <div class="form-container form-container_large" style="text-align:center;">

            <h2><?php echo htmlspecialchars($quiz['quiz_name']); ?></h2>

            <h3>Waiting for Teacher to Start Quiz...</h3>

            <p>
                Joined Students:
                <strong id="joinedCount">
                    <?php echo $joined_students; ?>
                </strong>
                /
                <?php echo $quiz['required_students']; ?>
            </p>

            <div id="countdownBox" style="display:none;">
                <h1 id="countdownText">3</h1>
            </div>

        </div>
    </div>
</div>

<script>
let liveQuizId = <?php echo $live_quiz_id; ?>;

function checkLiveStatus() {
    fetch("check-live-status.php?live_quiz_id=" + liveQuizId)
    .then(response => response.json())
    .then(data => {
        document.getElementById("joinedCount").innerText = data.joined_students;

        if (data.status === "started") {
            startCountdown();
        }
    });
}

let countdownStarted = false;

function startCountdown() {
    if (countdownStarted) return;

    countdownStarted = true;

    document.getElementById("countdownBox").style.display = "block";

    let count = 3;
    let text = document.getElementById("countdownText");

    let interval = setInterval(function () {
        text.innerText = count;

        if (count === 0) {
            clearInterval(interval);
            window.location.href = "take-live-quiz.php?live_quiz_id=" + liveQuizId;
        }

        count--;
    }, 1000);
}

setInterval(checkLiveStatus, 2000);
</script>

</body>
</html>