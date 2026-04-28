<?php
include '../config/db.php';
redirectTeacher();

$teacher_id = $_SESSION['teacher_id'];
$search = $_GET['search'] ?? '';

if ($search) {
    $sp = "%$search%";
    $results = $conn->prepare("SELECT r.* FROM results r JOIN quizzes qu ON r.quiz_id = qu.id WHERE qu.teacher_id = ? AND (r.student_name LIKE ? OR r.quiz_name LIKE ?) ORDER BY r.quiz_name, r.submission_time DESC");
    $results->bind_param("iss", $teacher_id, $sp, $sp);
} else {
    $results = $conn->prepare("SELECT r.* FROM results r JOIN quizzes qu ON r.quiz_id = qu.id WHERE qu.teacher_id = ? ORDER BY r.quiz_name, r.submission_time DESC");
    $results->bind_param("i", $teacher_id);
}
$results->execute();
$results = $results->get_result();

$total_students = $conn->prepare("SELECT COUNT(DISTINCT student_id) as total FROM results r JOIN quizzes qu ON r.quiz_id = qu.id WHERE qu.teacher_id = ?");
$total_students->bind_param("i", $teacher_id);
$total_students->execute();
$total_students = $total_students->get_result()->fetch_assoc()['total'];

$avg = $conn->prepare("SELECT AVG((score/total_questions)*100) as avg FROM results r JOIN quizzes qu ON r.quiz_id = qu.id WHERE qu.teacher_id = ?");
$avg->bind_param("i", $teacher_id);
$avg->execute();
$avg = $avg->get_result()->fetch_assoc()['avg'];

$results_by_quiz = [];
$total_submissions = 0;
while ($row = $results->fetch_assoc()) {
    $results_by_quiz[$row['quiz_name']][] = $row;
    $total_submissions++;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Performance - QuizMaster</title>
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
                    <a href="teacher-dashboard.php">Dashboard</a>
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
                            <li><a href="teacher-dashboard.php">
                                <i class="fas fa-tachometer-alt"></i> Dashboard
                            </a></li>
                            <li><a href="create-quiz.php">
                                <i class="fas fa-plus-circle"></i> Create Quiz
                            </a></li>
                            <li><a href="manage-quizzes.php">
                                <i class="fas fa-cogs"></i> Manage Quizzes
                            </a></li>
                            <li><a href="student-performance.php" class="active">
                                <i class="fas fa-chart-bar"></i> Student Performance
                            </a></li>
                        </ul>
                    </aside>

                    <main class="dashboard-content">
                        <div class="dashboard-header">
                            <h2><i class="fas fa-chart-bar"></i> Student Performance</h2>
                        </div>

                        <div class="stats-grid">
                            <div class="stat-card">
                                <h3><?php echo $total_students; ?></h3>
                                <p>Total Students</p>
                            </div>
                            <div class="stat-card">
                                <h3><?php echo round($avg ?? 0); ?>%</h3>
                                <p>Average Score</p>
                            </div>
                            <div class="stat-card">
                                <h3><?php echo $total_submissions; ?></h3>
                                <p>Total Submissions</p>
                            </div>
                        </div>

                        <form method="GET" action="" class="mb-3">
                            <div class="form-group" style="display: flex; gap: 10px;">
                                <input type="text" name="search" placeholder="Search by name or quiz..." value="<?php echo htmlspecialchars($search); ?>">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-search"></i> Search
                                </button>
                                <?php if ($search): ?>
                                    <a href="student-performance.php" class="btn btn-outline">
                                        <i class="fas fa-times"></i> Clear
                                    </a>
                                <?php endif; ?>
                            </div>
                        </form>

                        <?php if (!empty($results_by_quiz)): ?>
                            <?php foreach ($results_by_quiz as $quiz_name => $quiz_results): ?>
                                <div class="table-container" style="margin-bottom: 2rem;">
                                    <h3 style="margin-bottom: 1rem; color: var(--primary-color);">
                                        <i class="fas fa-clipboard-list"></i> <?php echo htmlspecialchars($quiz_name); ?>
                                    </h3>
                                    <table class="data-table">
                                        <thead>
                                            <tr>
                                                <th>Student Name</th>
                                                <th>Attempted</th>
                                                <th>Correct</th>
                                                <th>Incorrect</th>
                                                <th>Total Marks</th>
                                                <th>Positive Score</th>
                                                <th>Percentage</th>
                                                <th>Submitted</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($quiz_results as $result):
                                                $percentage = ($result['score'] / $result['total_questions']) * 100;
                                                $attempted = $result['attempted'] ?? $result['total_questions'];
                                                $incorrect = $result['incorrect_answers'] ?? ($attempted - $result['score']);
                                                $positive = $result['positive_score'] ?? ($result['score'] * 1);
                                            ?>
                                                <tr>
                                                    <td><strong><?php echo htmlspecialchars($result['student_name']); ?></strong></td>
                                                    <td><?php echo $attempted; ?></td>
                                                    <td><span style="color: green;"><?php echo $result['score']; ?></span></td>
                                                    <td><span style="color: red;"><?php echo $incorrect; ?></span></td>
                                                    <td><?php echo number_format($result['total_marks'] ?? 0, 2); ?></td>
                                                    <td><strong><?php echo number_format($positive, 2); ?></strong></td>
                                                    <td><?php echo round($percentage); ?>%</td>
                                                    <td><?php echo $result['submission_time']; ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="empty-state">
                                <i class="fas fa-chart-bar"></i>
                                <h3>No Results Yet</h3>
                                <p>Student performance will appear here after they submit quizzes</p>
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
