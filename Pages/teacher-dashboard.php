<?php
include '../config/db.php';
redirectTeacher();

$teacher_id = $_SESSION['teacher_id'];

$total_quizzes = $conn->prepare("SELECT COUNT(*) as total FROM quizzes WHERE teacher_id = ?");
$total_quizzes->bind_param("i", $teacher_id);
$total_quizzes->execute();
$total_quizzes = $total_quizzes->get_result()->fetch_assoc()['total'] ?? 0;

$total_questions = $conn->prepare("
    SELECT COUNT(q.id) as total
    FROM questions q
    JOIN quizzes qu ON q.quiz_id = qu.id
    WHERE qu.teacher_id = ?
");
$total_questions->bind_param("i", $teacher_id);
$total_questions->execute();
$total_questions = $total_questions->get_result()->fetch_assoc()['total'] ?? 0;

$total_submissions_query = $conn->query("
    SELECT
    (
        (SELECT COUNT(*) FROM results)
        +
        (SELECT COUNT(*) FROM live_results)
    ) AS total
");
$total_submissions = $total_submissions_query->fetch_assoc()['total'] ?? 0;

$quizzes = $conn->prepare("
    SELECT *
    FROM quizzes
    WHERE teacher_id = ?
    ORDER BY created_at DESC
");
$quizzes->bind_param("i", $teacher_id);
$quizzes->execute();
$quizzes = $quizzes->get_result();

$recent = $conn->prepare("
    SELECT * FROM (
        SELECT
            student_name,
            quiz_name,
            score,
            total_questions,
            is_auto_submitted,
            submission_time
        FROM results

        UNION ALL

        SELECT
            student_name,
            quiz_name,
            score,
            total_questions,
            is_auto_submitted,
            submission_time
        FROM live_results
    ) AS all_results
    ORDER BY submission_time DESC
    LIMIT 20
");
$recent->execute();
$recent = $recent->get_result();

$auto_stmt = $conn->prepare("
    SELECT * FROM (
        SELECT
            student_name,
            quiz_name,
            score,
            total_questions,
            is_auto_submitted,
            submission_time
        FROM results

        UNION ALL

        SELECT
            student_name,
            quiz_name,
            score,
            total_questions,
            is_auto_submitted,
            submission_time
        FROM live_results
    ) AS all_results
    WHERE is_auto_submitted = 1
    ORDER BY submission_time DESC
    LIMIT 10
");
$auto_stmt->execute();
$auto_result = $auto_stmt->get_result();
$auto_count = $auto_result->num_rows;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Dashboard - QuizMaster</title>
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
                            <h3><i class="fas fa-chalkboard-teacher"></i> Teacher</h3>
                            <p><?php echo htmlspecialchars($_SESSION['teacher_name'] ?? $_SESSION['teacher_email']); ?></p>
                        </div>
                        <ul class="sidebar-menu">
                            <li><a href="teacher-dashboard.php" class="active">
                                <i class="fas fa-tachometer-alt"></i> Dashboard
                            </a></li>
                            <li><a href="create-quiz.php">
                                <i class="fas fa-plus-circle"></i> Create Quiz
                            </a></li>
                            <li><a href="manage-quizzes.php">
                                <i class="fas fa-cogs"></i> Manage Quizzes
                            </a></li>
                            <li><a href="student-performance.php">
                                <i class="fas fa-chart-bar"></i> Student Performance
                            </a></li>
                            <li><a href="../logout.php">
                                <i class="fas fa-sign-out-alt"></i> Logout
                            </a></li>
                        </ul>
                    </aside>

                    <main class="dashboard-content">
                        <div class="dashboard-header">
                            <h2><i class="fas fa-tachometer-alt"></i> Teacher Dashboard</h2>
                            <a href="create-quiz.php" class="btn btn-primary">
                                <i class="fas fa-plus"></i> Create New Quiz
                            </a>
                        </div>

                        <?php if ($auto_count > 0): ?>
                        <div class="alert alert-danger" style="margin-bottom: 1.5rem;">
                            <h3><i class="fas fa-exclamation-triangle"></i> Security Alerts - Auto-Submitted Quizzes</h3>
                            <div class="table-container" style="margin-top: 1rem;">
                                <table class="data-table">
                                    <thead>
                                        <tr>
                                            <th>Student</th>
                                            <th>Quiz</th>
                                            <th>Score</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while ($row = $auto_result->fetch_assoc()): ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($row['student_name']); ?></td>
                                                <td><?php echo htmlspecialchars($row['quiz_name']); ?></td>
                                                <td><span class="score-badge score-low"><?php echo $row['score']; ?>/<?php echo $row['total_questions']; ?></span></td>
                                            </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <?php endif; ?>

                        <div class="stats-grid">
                            <div class="stat-card">
                                <h3><?php echo $total_quizzes; ?></h3>
                                <p>Total Quizzes</p>
                            </div>
                            <div class="stat-card">
                                <h3><?php echo $total_questions; ?></h3>
                                <p>Total Questions</p>
                            </div>
                            <div class="stat-card">
                                <h3><?php echo $total_submissions; ?></h3>
                                <p>Total Submissions</p>
                            </div>
                        </div>

                        <h3 class="mb-3"><i class="fas fa-list"></i> Your Quizzes</h3>
                        <?php if ($quizzes->num_rows > 0): ?>
                            <div class="quiz-grid">
                                <?php while ($quiz = $quizzes->fetch_assoc()):
                                    $qc = $conn->prepare("SELECT COUNT(*) as count FROM questions WHERE quiz_id = ?");
                                    $qc->bind_param("i", $quiz['id']);
                                    $qc->execute();
                                    $question_count = $qc->get_result()->fetch_assoc()['count'];
                                ?>
                                    <div class="quiz-card">
                                        <div class="quiz-card-header">
                                            <h3 class="quiz-card-title"><?php echo htmlspecialchars($quiz['quiz_name']); ?></h3>
                                        </div>
                                        <div class="quiz-card-info">
                                            <p><i class="fas fa-clock"></i> Duration: <?php echo $quiz['timer_duration']; ?> seconds</p>
                                            <p><i class="fas fa-question-circle"></i> Questions: <?php echo $question_count; ?></p>
                                        </div>
                                        <div class="quiz-card-actions">
                                            <a href="add-questions.php?quiz_id=<?php echo $quiz['id']; ?>" class="btn btn-primary btn-small">
                                                <i class="fas fa-plus"></i> Add Questions
                                            </a>
                                            <a href="manage-quizzes.php?delete=<?php echo $quiz['id']; ?>" class="btn btn-danger btn-small" onclick="return confirm('Delete this quiz?');">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </div>
                                    </div>
                                <?php endwhile; ?>
                            </div>
                        <?php endif; ?>

                        <h3 class="mt-4 mb-3"><i class="fas fa-history"></i> Recent Submissions</h3>
                        <?php if ($recent->num_rows > 0): ?>
                            <div class="table-container">
                                <table class="data-table">
                                    <thead>
                                        <tr>
                                            <th>Student Name</th>
                                            <th>Quiz</th>
                                            <th>Score</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while ($result = $recent->fetch_assoc()): ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($result['student_name']); ?></td>
                                                <td><?php echo htmlspecialchars($result['quiz_name']); ?></td>
                                                <td>
                                                    <span class="score-badge">
                                                        <?php echo $result['score']; ?>/<?php echo $result['total_questions']; ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <?php if ($result['is_auto_submitted'] == 1): ?>
                                                        <span class="score-badge score-low">AUTO-SUB</span>
                                                    <?php else: ?>
                                                        <span class="score-badge score-high">Normal</span>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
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
