<?php
include '../config/db.php';
redirectTeacher();

$live_quiz_id = intval($_GET['live_quiz_id'] ?? 0);

if ($live_quiz_id == 0) {
    header("Location: teacher-dashboard.php");
    exit();
}

$quiz_stmt = $conn->prepare("SELECT * FROM live_quizzes WHERE id = ?");
$quiz_stmt->bind_param("i", $live_quiz_id);
$quiz_stmt->execute();
$quiz = $quiz_stmt->get_result()->fetch_assoc();

if (!$quiz) {
    header("Location: teacher-dashboard.php");
    exit();
}

$result_stmt = $conn->prepare("
    SELECT *
    FROM live_results
    WHERE live_quiz_id = ?
    ORDER BY total_marks DESC, submission_time ASC
");
$result_stmt->bind_param("i", $live_quiz_id);
$result_stmt->execute();
$results = $result_stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Live Quiz Results</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="main-content">
    <div class="container">

        <div class="form-container form-container_large">

            <h2>Live Quiz Results</h2>

            <h3><?php echo htmlspecialchars($quiz['quiz_name']); ?></h3>

            <p>
                Quiz Code:
                <strong><?php echo htmlspecialchars($quiz['quiz_code']); ?></strong>
            </p>

            <?php if ($results->num_rows > 0): ?>

                <div class="table-container">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Rank</th>
                                <th>Student Name</th>
                                <th>Email</th>
                                <th>Score</th>
                                <th>Total Marks</th>
                                <th>Submitted At</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php
                            $rank = 1;
                            while ($row = $results->fetch_assoc()):
                            ?>
                            <tr>
                                <td>#<?php echo $rank++; ?></td>

                                <td>
                                    <?php echo htmlspecialchars($row['student_name']); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($row['student_email']); ?>
                                </td>

                                <td>
                                    <?php echo $row['score']; ?>/<?php echo $row['total_questions']; ?>
                                </td>

                                <td>
                                    <?php echo $row['total_marks']; ?>
                                </td>

                                <td>
                                    <?php echo $row['submission_time']; ?>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>

            <?php else: ?>

                <p>No results yet. Students are still attempting the quiz.</p>

            <?php endif; ?>

            <br>

            <a href="teacher-dashboard.php" class="btn btn-primary">
                Back to Dashboard
            </a>

        </div>
    </div>
</div>

</body>
</html>