<?php
session_start();
include '../config/db.php';
header('Content-Type: application/json');

if (!isset($_SESSION['student_id'])) {
    echo json_encode(['action' => 'error', 'message' => 'Not logged in']);
    exit();
}

$input = json_decode(file_get_contents('php://input'), true);
if (!$input || !isset($input['quiz_id'])) {
    echo json_encode(['action' => 'error', 'message' => 'Quiz ID not received']);
    exit();
}

echo json_encode(['action' => 'auto_submit', 'message' => 'Security violation detected.']);
exit();
