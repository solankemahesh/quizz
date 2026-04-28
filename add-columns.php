<?php
include 'config/db.php';

$sql = "ALTER TABLE results
        ADD COLUMN IF NOT EXISTS attempted INT DEFAULT 0,
        ADD COLUMN IF NOT EXISTS incorrect_answers INT DEFAULT 0,
        ADD COLUMN IF NOT EXISTS positive_score DECIMAL(8,2) DEFAULT 0.00,
        ADD COLUMN IF NOT EXISTS quiz_id INT DEFAULT 0,
        ADD COLUMN IF NOT EXISTS quiz_id INT DEFAULT 0";
$conn->query($sql);
$conn->query("ALTER TABLE results ADD FOREIGN KEY IF NOT EXISTS (quiz_id) REFERENCES quizzes(id) ON DELETE CASCADE");

if ($conn->query($sql)) {
    echo "<h2>Columns added successfully!</h2>";
    echo "<p>Please delete this file (add-columns.php) now.</p>";
    echo "<a href='Pages/student-performance.php'>Go to Student Performance</a>";
} else {
    echo "Error: " . $conn->error;
}
?>
