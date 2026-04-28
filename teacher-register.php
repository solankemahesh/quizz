<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Registration - QuizMaster</title>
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
                    <a href="teacher-login.php">Login</a>
                </div>
            </div>
        </nav>

        <div class="main-content">
            <div class="container">
                <div class="form-container">
                    <div class="form-header">
                        <h2><i class="fas fa-chalkboard-teacher"></i> Teacher Registration</h2>
                        <p>Create your account to start creating quizzes</p>
                    </div>

                    <?php
                    include 'config/db.php';

                    $error = '';

                    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                        $name = trim($_POST['name'] ?? '');
                        $email = trim($_POST['email'] ?? '');
                        $password = $_POST['password'] ?? '';
                        $confirm_password = $_POST['confirm_password'] ?? '';

                        if (empty($name) || empty($email) || empty($password) || empty($confirm_password)) {
                            $error = 'Please fill in all fields';
                        } elseif (strlen($password) < 6) {
                            $error = 'Password must be at least 6 characters';
                        } elseif ($password !== $confirm_password) {
                            $error = 'Passwords do not match';
                        } else {
                            $check = $conn->prepare("SELECT id FROM teachers WHERE email = ?");
                            $check->bind_param("s", $email);
                            $check->execute();
                            
                            if ($check->get_result()->num_rows > 0) {
                                $error = 'Email already registered';
                            } else {
                                $hash = password_hash($password, PASSWORD_DEFAULT);
                                $stmt = $conn->prepare("INSERT INTO teachers (name, email, password) VALUES (?, ?, ?)");
                                $stmt->bind_param("sss", $name, $email, $hash);
                                if ($stmt->execute()) {
                                    $_SESSION['teacher_id'] = $stmt->insert_id;
                                    $_SESSION['teacher_name'] = $name;
                                    $_SESSION['teacher_email'] = $email;
                                    header("Location: Pages/teacher-dashboard.php");
                                    exit();
                                } else {
                                    $error = 'Registration failed';
                                }
                            }
                        }
                    }
                    if ($error) echo '<div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> ' . $error . '</div>';
                    ?>

                    <form method="POST">
                        <div class="form-group">
                            <label for="name">
                                <i class="fas fa-user"></i> Full Name
                            </label>
                            <input type="text" id="name" name="name" placeholder="Enter your full name" required>
                        </div>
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
                            <input type="password" id="password" name="password" placeholder="Create a password (min 6 chars)" required>
                        </div>
                        <div class="form-group">
                            <label for="confirm_password">
                                <i class="fas fa-lock"></i> Confirm Password
                            </label>
                            <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirm your password" required>
                        </div>
                        <button type="submit" class="btn btn-success btn-block">
                            <i class="fas fa-user-plus"></i> Register
                        </button>
                    </form>

                    <div class="form-footer">
                        <p>Already have an account? <a href="teacher-login.php">Login here</a></p>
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
