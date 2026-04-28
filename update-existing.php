<?php
include 'config/db.php';

// First add columns if they don't exist
$conn->query("ALTER TABLE results ADD COLUMN IF NOT EXISTS attempted INT DEFAULT 0");
$conn->query("ALTER TABLE results ADD COLUMN IF NOT EXISTS incorrect_answers INT DEFAULT 0");
$conn->query("ALTER TABLE results ADD COLUMN IF NOT EXISTS positive_score DECIMAL(8,2) DEFAULT 0.00");

// Update existing records
$result = $conn->query("SELECT id, score, total_questions FROM results WHERE attempted = 0 OR attempted IS NULL");

while ($row = $result->fetch_assoc()) {
    $id = $row['id'];
    $score = $row['score'];
    $total = $row['total_questions'];
    $attempted = $total; // Assume all were attempted
    $incorrect = $total - $score;
    $positive = $score * 1.00; // Default 1 point per correct answer

    $stmt = $conn->prepare("UPDATE results SET attempted = ?, incorrect_answers = ?, positive_score = ? WHERE id = ?");
    $stmt->bind_param("iidi", $attempted, $incorrect, $positive, $id);
    $stmt->execute();
}

echo "Updated " . $result->num_rows . " existing records.<br>";
echo "<a href='Pages/student-performance.php'>Go to Student Performance</a>";
?>
