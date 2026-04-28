<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Login - QuizMaster</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="page-wrapper">
        <nav class="navbar">
            <div class="container">
                <a href="home.php" class="logo">
                    <i class="fas fa-graduation-cap"></i>
                    QuizMaster
                </a>
                <div class="nav-links">
                    <a href="home.php">Home</a>
                    <a href="student-login.php">Student Login</a>
                    <a href="student-register.php">Register</a>
                    <a href="teacher-register.php">Teacher Register</a>
                </div>
            </div>
        </nav>

        <div class="main-content">
            <div class="container">
                <div class="form-container">
                    <div class="form-header">
                        <h2><i class="fas fa-chalkboard-teacher"></i> Teacher Login</h2>
                        <p>Enter your credentials to manage quizzes</p>
                    </div>

                    <?php
                    include 'config/db.php';
                    $error = '';
                    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                        $email = trim($_POST['email'] ?? '');
                        $password = $_POST['password'] ?? '';
                        if (empty($email) || empty($password)) {
                            $error = 'Please fill in all fields';
                        } else {
                            $stmt = $conn->prepare("SELECT * FROM teachers WHERE email = ?");
                            $stmt->bind_param("s", $email);
                            $stmt->execute();
                            $teacher = $stmt->get_result()->fetch_assoc();
                            if ($teacher && password_verify($password, $teacher['password'])) {
                                $_SESSION['teacher_id'] = $teacher['id'];
                                $_SESSION['teacher_name'] = $teacher['name'];
                                $_SESSION['teacher_email'] = $teacher['email'];
                                header("Location: Pages/teacher-dashboard.php");
                                exit();
                            } else {
                                $error = 'Invalid email or password';
                            }
                        }
                    }
                    if ($error) echo '<div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> ' . $error . '</div>';
                    ?>

                    <form method="POST">
                        <div class="form-group">
                            <label for="email">
                                <i class="fas fa-envelope"></i> Email Address
                            </label>
                            <input type="email" id="email" name="email" placeholder="Enter your email" required>
                        </div>
                        <div class="form-group">
                            <label for="password">
                                <i class="fas fa-lock"></i> Password
                            </label>
                            <input type="password" id="password" name="password" placeholder="Enter your password" required>
                        </div>
                        <button type="submit" class="btn btn-success btn-block">
                            <i class="fas fa-sign-in-alt"></i> Login
                        </button>
                    </form>

                    <div class="form-footer">
                        <p>Don't have an account? <a href="teacher-register.php">Register here</a></p>
                    </div>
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
