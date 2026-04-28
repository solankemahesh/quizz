<?php
include 'config/db.php';

echo "<h2>Adding columns to results table...</h2>";

// Check if columns exist and add them
$columns = [
    'attempted' => 'INT DEFAULT 0',
    'incorrect_answers' => 'INT DEFAULT 0',
    'positive_score' => 'DECIMAL(8,2) DEFAULT 0.00'
];

foreach ($columns as $col => $definition) {
    $check = $conn->query("SHOW COLUMNS FROM results LIKE '$col'");
    if ($check->num_rows == 0) {
        $sql = "ALTER TABLE results ADD COLUMN $col $definition";
        if ($conn->query($sql)) {
            echo "<p>Added column: $col</p>";
        } else {
            echo "<p>Error adding $col: " . $conn->error . "</p>";
        }
    } else {
        echo "<p>Column $col already exists</p>";
    }
}

// Update existing records
echo "<h3>Updating existing records...</h3>";
$result = $conn->query("SELECT id, score, total_questions FROM results");

$count = 0;
while ($row = $result->fetch_assoc()) {
    $id = $row['id'];
    $score = $row['score'];
    $total = $row['total_questions'];
    $attempted = $total;
    $incorrect = $total - $score;
    $positive = $score * 1.00;

    $stmt = $conn->prepare("UPDATE results SET attempted = ?, incorrect_answers = ?, positive_score = ? WHERE id = ?");
    $stmt->bind_param("iidi", $attempted, $incorrect, $positive, $id);
    if ($stmt->execute()) {
        $count++;
    }
}

echo "<p>Updated $count records</p>";
echo "<p><strong>Done! Delete this file now.</strong></p>";
echo "<a href='Pages/quiz-take.php?quiz_id=1'>Test Quiz Page</a>";
?>
