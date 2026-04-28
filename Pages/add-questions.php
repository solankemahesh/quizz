<?php
include '../config/db.php';
redirectTeacher();

$quiz_id = intval($_GET['quiz_id'] ?? 0);
$quiz = $conn->prepare("SELECT * FROM quizzes WHERE id = ? AND teacher_id = ?");
$quiz->bind_param("ii", $quiz_id, $_SESSION['teacher_id']);
$quiz->execute();
$quiz = $quiz->get_result()->fetch_assoc();

if (!$quiz) {
    header("Location: teacher-dashboard.php");
    exit();
}

$questions = $conn->prepare("SELECT * FROM questions WHERE quiz_id = ?");
$questions->bind_param("i", $quiz_id);
$questions->execute();
$questions = $questions->get_result();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $question = trim($_POST['question'] ?? '');
    $o1 = trim($_POST['option1'] ?? '');
    $o2 = trim($_POST['option2'] ?? '');
    $o3 = trim($_POST['option3'] ?? '');
    $o4 = trim($_POST['option4'] ?? '');
    $correct = $_POST['correct_answer'] ?? '';
    
    if ($question && $o1 && $o2 && $o3 && $o4 && $correct) {
        $stmt = $conn->prepare("INSERT INTO questions (quiz_id, question, option1, option2, option3, option4, correct_answer) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("issssss", $quiz_id, $question, $o1, $o2, $o3, $o4, $correct);
        if ($stmt->execute()) {
            header("Location: add-questions.php?quiz_id=$quiz_id&success=1");
            exit();
        }
    }
}

$questions->data_seek(0);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Questions - QuizMaster</title>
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
                <div class="form-container">
                    <div class="form-header">
                        <h2><i class="fas fa-question-circle"></i> Add Questions</h2>
                        <p>Quiz: <strong><?php echo htmlspecialchars($quiz['quiz_name']); ?></strong> (<?php echo $quiz['timer_duration']; ?> seconds)</p>
                    </div>

                    <?php if (isset($_GET['success'])): ?>
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle"></i> Question added successfully!
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="">
                        <div class="form-group">
                            <label for="question">
                                <i class="fas fa-question"></i> Question
                            </label>
                            <textarea id="question" name="question" placeholder="Enter your question" rows="3" required></textarea>
                        </div>

                        <div class="form-group">
                            <label for="option1">
                                <i class="fas fa-circle"></i> Option 1
                            </label>
                            <input type="text" id="option1" name="option1" placeholder="Enter option 1" required>
                        </div>

                        <div class="form-group">
                            <label for="option2">
                                <i class="fas fa-circle"></i> Option 2
                            </label>
                            <input type="text" id="option2" name="option2" placeholder="Enter option 2" required>
                        </div>

                        <div class="form-group">
                            <label for="option3">
                                <i class="fas fa-circle"></i> Option 3
                            </label>
                            <input type="text" id="option3" name="option3" placeholder="Enter option 3" required>
                        </div>

                        <div class="form-group">
                            <label for="option4">
                                <i class="fas fa-circle"></i> Option 4
                            </label>
                            <input type="text" id="option4" name="option4" placeholder="Enter option 4" required>
                        </div>

                        <div class="form-group">
                            <label for="correct_answer">
                                <i class="fas fa-check"></i> Correct Answer
                            </label>
                            <select id="correct_answer" name="correct_answer" required>
                                <option value="">-- Select Correct Option --</option>
                                <option value="option1">Option 1</option>
                                <option value="option2">Option 2</option>
                                <option value="option3">Option 3</option>
                                <option value="option4">Option 4</option>
                            </select>
                        </div>

                        <button type="submit" class="btn btn-primary btn-block">
                            <i class="fas fa-plus"></i> Add Question
                        </button>
                    </form>

                    <div class="form-footer">
                        <a href="teacher-dashboard.php"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
                    </div>

                    <h3 class="mt-4 mb-3"><i class="fas fa-list"></i> Added Questions (<?php echo $questions->num_rows; ?>)</h3>
                    <?php if ($questions->num_rows > 0): ?>
                        <div class="table-container">
                            <table class="data-table">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Question</th>
                                        <th>Correct Answer</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $q_num = 1; while ($q = $questions->fetch_assoc()): ?>
                                        <tr>
                                            <td><?php echo $q_num++; ?></td>
                                            <td><?php echo htmlspecialchars($q['question']); ?></td>
                                            <td><span class="score-badge score-high"><?php echo $q['correct_answer']; ?></span></td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <p class="text-center" style="color: var(--light-text);">No questions added yet</p>
                    <?php endif; ?>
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
