<?php
include '../config/db.php';
redirectStudent();

$student_id = $_SESSION['student_id'];

$stmt = $conn->prepare("SELECT * FROM quizzes ORDER BY created_at DESC");
$stmt->execute();
$quizzes = $stmt->get_result();

$history_stmt = $conn->prepare("SELECT r.* FROM results r LEFT JOIN quizzes q ON r.quiz_name = q.quiz_name WHERE r.student_id = ? AND q.quiz_name IS NOT NULL ORDER BY r.submission_time DESC LIMIT 5");
$history_stmt->bind_param("i", $student_id);
$history_stmt->execute();
$history = $history_stmt->get_result();

$total_taken = $conn->prepare("SELECT COUNT(*) as total FROM results WHERE student_id = ?");
$total_taken->bind_param("i", $student_id);
$total_taken->execute();
$total_taken = $total_taken->get_result()->fetch_assoc()['total'];

$avg_score = $conn->prepare("SELECT AVG((score/total_questions)*100) as avg FROM results WHERE student_id = ?");
$avg_score->bind_param("i", $student_id);
$avg_score->execute();
$avg_score = $avg_score->get_result()->fetch_assoc()['avg'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard - QuizMaster</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="page-wrapper">
        <nav class="navbar">
            <div class="container">
                <a href="../home.php" class="logo">
                    <i class="fas fa-graduation-cap"></i>
                    QuizMaster
                </a>

                <div class="nav-links">
                    <a href="../home.php">Home</a>

                    <a href="../logout.php" class="btn btn-danger">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </div>
            </div>
        </nav>

        <div class="main-content">
            <div class="container">
                <div class="dashboard-container">

                    <aside class="sidebar">
                        <div class="sidebar-user">
                            <h3>
                                <i class="fas fa-user-graduate"></i> Welcome!
                            </h3>

                            <p><?php echo htmlspecialchars($_SESSION['student_name']); ?></p>
                        </div>

                        <ul class="sidebar-menu">
                            <li>
                                <a href="student-dashboard.php" class="active">
                                    <i class="fas fa-tachometer-alt"></i> Dashboard
                                </a>
                            </li>

                            <li>
                                <a href="join-live-quiz.php">
                                    <i class="fas fa-broadcast-tower"></i> Join Live Quiz
                                </a>
                            </li>

                            <li>
                                <a href="../logout.php">
                                    <i class="fas fa-sign-out-alt"></i> Logout
                                </a>
                            </li>
                        </ul>
                    </aside>

                    <main class="dashboard-content">
                        <div class="dashboard-header">
                            <h2>
                                <i class="fas fa-tachometer-alt"></i> Student Dashboard
                            </h2>

                            <a href="join-live-quiz.php" class="btn btn-primary">
                                <i class="fas fa-broadcast-tower"></i> Join Live Quiz
                            </a>
                        </div>

                        <div class="stats-grid">
                            <div class="stat-card">
                                <h3><?php echo $quizzes->num_rows; ?></h3>
                                <p>Available Quizzes</p>
                            </div>

                            <div class="stat-card">
                                <h3><?php echo $total_taken; ?></h3>
                                <p>Quizzes Taken</p>
                            </div>

                            <div class="stat-card">
                                <h3><?php echo round($avg_score ?? 0); ?>%</h3>
                                <p>Average Score</p>
                            </div>
                        </div>

                        <h3 class="mb-3">
                            <i class="fas fa-list"></i> Available Quizzes
                        </h3>

                        <?php if ($quizzes->num_rows > 0): ?>
                            <div class="quiz-grid">

                                <?php while ($quiz = $quizzes->fetch_assoc()):
                                    $qc_stmt = $conn->prepare("SELECT COUNT(*) as qc FROM questions WHERE quiz_id = ?");
                                    $qc_stmt->bind_param("i", $quiz['id']);
                                    $qc_stmt->execute();
                                    $question_count = $qc_stmt->get_result()->fetch_assoc()['qc'];
                                ?>

                                <div class="quiz-card">
                                    <div class="quiz-card-header">
                                        <h3 class="quiz-card-title">
                                            <?php echo htmlspecialchars($quiz['quiz_name']); ?>
                                        </h3>
                                    </div>

                                    <div class="quiz-card-info">
                                        <p>
                                            <i class="fas fa-clock"></i>
                                            Duration: <?php echo $quiz['timer_duration']; ?> seconds
                                        </p>

                                        <p>
                                            <i class="fas fa-question-circle"></i>
                                            Questions: <?php echo $question_count; ?>
                                        </p>
                                    </div>

                                    <?php
                                    $check_attempted = $conn->prepare("SELECT id FROM results WHERE student_id = ? AND quiz_name = ?");
                                    $check_attempted->bind_param("is", $student_id, $quiz['quiz_name']);
                                    $check_attempted->execute();
                                    $attempted = $check_attempted->get_result()->num_rows > 0;
                                    ?>

                                    <div class="quiz-card-actions">
                                        <?php if ($attempted): ?>

                                            <span class="btn btn-success btn-small" style="cursor: not-allowed;">
                                                <i class="fas fa-check"></i> Completed
                                            </span>

                                        <?php elseif ($question_count > 0): ?>

                                            <a href="quiz-take.php?quiz_id=<?php echo $quiz['id']; ?>" class="btn btn-primary btn-small">
                                                <i class="fas fa-play"></i> Start Quiz
                                            </a>

                                        <?php else: ?>

                                            <span class="btn btn-warning btn-small" style="cursor: not-allowed;">
                                                <i class="fas fa-lock"></i> No Questions
                                            </span>

                                        <?php endif; ?>
                                    </div>
                                </div>

                                <?php endwhile; ?>
                            </div>

                        <?php else: ?>

                            <div class="empty-state">
                                <i class="fas fa-folder-open"></i>
                                <h3>No Quizzes Available</h3>
                                <p>Check back later for new quizzes</p>
                            </div>

                        <?php endif; ?>

                        <h3 class="mt-4 mb-3">
                            <i class="fas fa-history"></i> Recent Attempts
                        </h3>

                        <?php if ($history->num_rows > 0): ?>

                            <div class="table-container">
                                <table class="data-table">
                                    <thead>
                                        <tr>
                                            <th>Quiz</th>
                                            <th>Score</th>
                                            <th>Percentage</th>
                                            <th>Status</th>
                                            <th>Date</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        <?php while ($h = $history->fetch_assoc()):
                                            $percentage = ($h['score'] / $h['total_questions']) * 100;
                                        ?>

                                        <tr>
                                            <td><?php echo htmlspecialchars($h['quiz_name']); ?></td>

                                            <td>
                                                <?php echo $h['score']; ?>/<?php echo $h['total_questions']; ?>
                                            </td>

                                            <td>
                                                <?php echo round($percentage); ?>%
                                            </td>

                                            <td>
                                                <?php echo $h['is_auto_submitted'] ? '<span style="color:red;">AUTO-SUB</span>' : 'Normal'; ?>
                                            </td>

                                            <td>
                                                <?php echo $h['submission_time']; ?>
                                            </td>
                                        </tr>

                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>

                        <?php else: ?>

                            <p>No quizzes taken yet</p>

                        <?php endif; ?>
                    </main>
                </div>
            </div>
        </div>

        <footer class="footer">
            <div class="container">
                <p>&copy; 2026 QuizMaster - Online Quiz Management System</p>
            </div>
        </footer>
    </div>
</body>
</html>