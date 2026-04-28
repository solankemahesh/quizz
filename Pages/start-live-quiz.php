<?php
include '../config/db.php';
redirectTeacher();

$live_quiz_id = intval($_GET['live_quiz_id'] ?? 0);

if ($live_quiz_id == 0) {
    header("Location: teacher-dashboard.php");
    exit();
}

$stmt = $conn->prepare("SELECT * FROM live_quizzes WHERE id = ?");
$stmt->bind_param("i", $live_quiz_id);
$stmt->execute();
$quiz = $stmt->get_result()->fetch_assoc();

if (!$quiz) {
    header("Location: teacher-dashboard.php");
    exit();
}

$count_stmt = $conn->prepare("SELECT COUNT(*) as total FROM live_participants WHERE live_quiz_id = ?");
$count_stmt->bind_param("i", $live_quiz_id);
$count_stmt->execute();
$joined_students = $count_stmt->get_result()->fetch_assoc()['total'];

if (isset($_POST['start_quiz'])) {
    $update = $conn->prepare("UPDATE live_quizzes SET status = 'started' WHERE id = ?");
    $update->bind_param("i", $live_quiz_id);
    $update->execute();

    header("Location: view-live-results.php?live_quiz_id=" . $live_quiz_id);
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Start Live Quiz</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="main-content">
    <div class="container">
        <div class="form-container form-container_large" style="text-align:center;">

            <h2><?php echo htmlspecialchars($quiz['quiz_name']); ?></h2>

            <p>
                Quiz Code:
                <strong><?php echo htmlspecialchars($quiz['quiz_code']); ?></strong>
            </p>

            <p>
                Joined Students:
                <strong id="joinedCount">
                    <?php echo $joined_students; ?>
                </strong>
                /
                <?php echo $quiz['required_students']; ?>
            </p>

            <form method="POST">
                <button type="submit" name="start_quiz" class="btn btn-success btn-block">
                    Start Live Quiz
                </button>
            </form>

        </div>
    </div>
</div>

<script>
let liveQuizId = <?php echo $live_quiz_id; ?>;

function updateJoinedCount() {
    fetch("check-live-status.php?live_quiz_id=" + liveQuizId)
    .then(response => response.json())
    .then(data => {
        document.getElementById("joinedCount").innerText = data.joined_students;
    });
}

setInterval(updateJoinedCount, 2000);
</script>

</body>
</html>