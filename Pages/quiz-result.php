<?php
include '../config/db.php';

if (!isset($_SESSION['student_id'])) {
    header("Location: ../student-login.php");
    exit();
}

$score = intval($_GET['score'] ?? 0);
$total = intval($_GET['total'] ?? 0);
$marks = floatval($_GET['marks'] ?? 0);
$quiz_name = $_GET['quiz'] ?? '';
$percentage = $total > 0 ? round(($score / $total) * 100) : 0;

if ($percentage >= 70) {
    $result_class = 'success';
    $result_title = 'Excellent!';
} elseif ($percentage >= 40) {
    $result_class = 'partial';
    $result_title = 'Good Job!';
} else {
    $result_class = 'fail';
    $result_title = 'Keep Practicing!';
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Quiz Result</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="page-wrapper">
        <div class="main-content">
            <div class="container">
                <div class="result-container">
                    <div class="result-icon <?php echo $result_class; ?>">
                        <i class="fas fa-trophy"></i>
                    </div>
                    <h2><?php echo $result_title; ?></h2>
                    <div class="result-score"><?php echo $score; ?>/<?php echo $total; ?></div>
                    <p><?php echo $percentage; ?>% Correct</p>

                    <div class="result-details">
                        <p><strong>Quiz:</strong> <?php echo htmlspecialchars($quiz_name); ?></p>
                        <p><strong>Correct:</strong> <?php echo $score; ?></p>
                        <p><strong>Wrong:</strong> <?php echo $total - $score; ?></p>
                        <?php if ($marks != 0): ?>
                        <p><strong>Total Marks:</strong> <?php echo number_format($marks, 2); ?></p>
                        <?php endif; ?>
                    </div>

                    <a href="student-dashboard.php" class="btn btn-primary">Back to Dashboard</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
