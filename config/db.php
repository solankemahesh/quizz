<?php
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'quiz_db');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$conn = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

function isStudentLoggedIn() {
    return isset($_SESSION['student_id']) && isset($_SESSION['student_email']);
}

function isTeacherLoggedIn() {
    return isset($_SESSION['teacher_id']) && isset($_SESSION['teacher_email']);
}

function redirectStudent() {
    if (!isStudentLoggedIn()) {
        header("Location: ../student-login.php");
        exit();
    }
}

function redirectTeacher() {
    if (!isTeacherLoggedIn()) {
        header("Location: ../teacher-login.php");
        exit();
    }
}

function redirectIfLoggedIn() {
    if (isStudentLoggedIn()) {
        header("Location: Pages/student-dashboard.php");
        exit();
    }
    if (isTeacherLoggedIn()) {
        header("Location: Pages/teacher-dashboard.php");
        exit();
    }
}
?>
