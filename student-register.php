<!DOCTYPE html>
<html>
<head>
    <title>Student Registration</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="page-wrapper">
        <nav class="navbar">
            <div class="container">
                <a href="home.php" class="logo">QuizMaster</a>
                <div class="nav-links">
                    <a href="student-login.php">Login</a>
                    <a href="teacher-login.php">Teacher Login</a>
                </div>
            </div>
        </nav>

        <div class="main-content">
            <div class="container">
                <div class="form-container">
                    <h2>Student Registration</h2>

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
                            $check = $conn->prepare("SELECT id FROM students WHERE email = ?");
                            $check->bind_param("s", $email);
                            $check->execute();
                            
                            if ($check->get_result()->num_rows > 0) {
                                $error = 'Email already registered';
                            } else {
                                $hash = password_hash($password, PASSWORD_DEFAULT);
                                $stmt = $conn->prepare("INSERT INTO students (name, email, password) VALUES (?, ?, ?)");
                                $stmt->bind_param("sss", $name, $email, $hash);
                                if ($stmt->execute()) {
                                    echo '<div class="alert alert-success">Registration successful! You can now login.</div>';
                                } else {
                                    $error = 'Registration failed';
                                }
                            }
                        }
                    }
                    if ($error) echo '<div class="alert alert-error">' . $error . '</div>';
                    ?>

                    <form method="POST">
                        <div class="form-group">
                            <label>Full Name</label>
                            <input type="text" name="name" placeholder="Enter your full name" required>
                        </div>
                        <div class="form-group">
                            <label>Email Address</label>
                            <input type="email" name="email" placeholder="Enter your email" required>
                        </div>
                        <div class="form-group">
                            <label>Password</label>
                            <input type="password" name="password" placeholder="Create a password (min 6 chars)" required>
                        </div>
                        <div class="form-group">
                            <label>Confirm Password</label>
                            <input type="password" name="confirm_password" placeholder="Confirm your password" required>
                        </div>
                        <button type="submit" class="btn btn-primary btn-block">Register</button>
                    </form>

                    <p>Already have an account? <a href="student-login.php">Login here</a></p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
