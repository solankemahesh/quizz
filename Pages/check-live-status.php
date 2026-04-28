<?php
include '../config/db.php';
redirectStudent();

header("Content-Type: application/json");

$live_quiz_id = intval($_GET['live_quiz_id'] ?? 0);

if ($live_quiz_id == 0) {
    echo json_encode([
        "status" => "invalid",
        "joined_students" => 0
    ]);
    exit();
}

$stmt = $conn->prepare("SELECT status, required_students FROM live_quizzes WHERE id = ?");
$stmt->bind_param("i", $live_quiz_id);
$stmt->execute();
$quiz = $stmt->get_result()->fetch_assoc();

if (!$quiz) {
    echo json_encode([
        "status" => "not_found",
        "joined_students" => 0
    ]);
    exit();
}

$count_stmt = $conn->prepare("SELECT COUNT(*) as total FROM live_participants WHERE live_quiz_id = ?");
$count_stmt->bind_param("i", $live_quiz_id);
$count_stmt->execute();
$joined_students = $count_stmt->get_result()->fetch_assoc()['total'];

echo json_encode([
    "status" => $quiz['status'],
    "joined_students" => $joined_students,
    "required_students" => $quiz['required_students']
]);
exit();