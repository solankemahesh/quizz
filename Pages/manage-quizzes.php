<?php
include '../config/db.php';
redirectTeacher();

$teacher_id = $_SESSION['teacher_id'];

if (isset($_GET['delete'])) {
    $quiz_id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM quizzes WHERE id = ? AND teacher_id = ?");
    $stmt->bind_param("ii", $quiz_id, $teacher_id);
    $stmt->execute();
    header("Location: manage-quizzes.php");
    exit();
}

$stmt = $conn->prepare("SELECT * FROM quizzes WHERE teacher_id = ? ORDER BY created_at DESC");
$stmt->bind_param("i", $teacher_id);
$stmt->execute();
$quizzes = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Quizzes - QuizMaster</title>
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
                            <li><a href="manage-quizzes.php" class="active">
                                <i class="fas fa-cogs"></i> Manage Quizzes
                            </a></li>
                            <li><a href="student-performance.php">
                                <i class="fas fa-chart-bar"></i> Student Performance
                            </a></li>
                        </ul>
                    </aside>

                    <main class="dashboard-content">
                        <div class="dashboard-header">
                            <h2><i class="fas fa-cogs"></i> Manage Quizzes</h2>
                            <a href="create-quiz.php" class="btn btn-primary">
                                <i class="fas fa-plus"></i> Create New Quiz
                            </a>
                        </div>

                        <?php if ($quizzes->num_rows > 0): ?>
                            <div class="table-container">
                                <table class="data-table">
                                    <thead>
                                        <tr>
                                            <th>Quiz Name</th>
                                            <th>Duration</th>
                                            <th>Questions</th>
                                            <th>Created</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while ($quiz = $quizzes->fetch_assoc()):
                                            $q_count = $conn->prepare("SELECT COUNT(*) as count FROM questions WHERE quiz_id = ?");
                                            $q_count->bind_param("i", $quiz['id']);
                                            $q_count->execute();
                                            $q_count = $q_count->get_result()->fetch_assoc()['count'];
                                        ?>
                                            <tr>
                                                <td><strong><?php echo htmlspecialchars($quiz['quiz_name']); ?></strong></td>
                                                <td><?php echo $quiz['timer_duration']; ?> sec</td>
                                                <td><?php echo $q_count; ?></td>
                                                <td><?php echo date('M d, Y', strtotime($quiz['created_at'])); ?></td>
                                                <td>
                                                    <div class="d-flex gap-1">
                                                        <a href="add-questions.php?quiz_id=<?php echo $quiz['id']; ?>" class="btn btn-primary btn-small">
                                                            <i class="fas fa-edit"></i> Questions
                                                        </a>
                                                        <a href="manage-quizzes.php?delete=<?php echo $quiz['id']; ?>" class="btn btn-danger btn-small" onclick="return confirm('Delete this quiz and all its questions?');">
                                                            <i class="fas fa-trash"></i>
                                                        </a>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="empty-state">
                                <i class="fas fa-folder-open"></i>
                                <h3>No Quizzes Yet</h3>
                                <p>Create your first quiz to manage</p>
                                <a href="create-quiz.php" class="btn btn-primary">
                                    <i class="fas fa-plus"></i> Create Quiz
                                </a>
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
