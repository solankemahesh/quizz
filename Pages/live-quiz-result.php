<?php
include '../config/db.php';
redirectStudent();

$student_id = $_SESSION['student_id'];
$live_quiz_id = intval($_GET['live_quiz_id'] ?? 0);

if ($live_quiz_id == 0) {
    header("Location: student-dashboard.php");
    exit();
}

$stmt = $conn->prepare("SELECT * FROM live_results WHERE live_quiz_id = ? AND student_id = ?");
$stmt->bind_param("ii", $live_quiz_id, $student_id);
$stmt->execute();
$result = $stmt->get_result()->fetch_assoc();

if (!$result) {
    header("Location: student-dashboard.php");
    exit();
}

$rank_stmt = $conn->prepare("
    SELECT COUNT(*) + 1 as rank_position
    FROM live_results
    WHERE live_quiz_id = ?
    AND total_marks > ?
");
$rank_stmt->bind_param("id", $live_quiz_id, $result['total_marks']);
$rank_stmt->execute();
$rank = $rank_stmt->get_result()->fetch_assoc()['rank_position'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Live Quiz Result</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="main-content">
    <div class="container">
        <div class="form-container form-container_large" style="text-align:center;">

            <h2>Live Quiz Result</h2>

            <h3><?php echo htmlspecialchars($result['quiz_name']); ?></h3>

            <p>
                Score:
                <strong>
                    <?php echo $result['score']; ?>/<?php echo $result['total_questions']; ?>
                </strong>
            </p>

            <p>
                Total Marks:
                <strong>
                    <?php echo $result['total_marks']; ?>
                </strong>
            </p>

            <p>
                Your Rank:
                <strong>
                    #<?php echo $rank; ?>
                </strong>
            </p>

            <a href="student-dashboard.php" class="btn btn-primary">
                Back to Dashboard
            </a>

        </div>
    </div>
</div>

</body>
</html>