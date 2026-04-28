<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Quiz Management System</title>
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
                    <a href="teacher-login.php">Teacher Portal</a>
                </div>
            </div>
        </nav>

        <div class="main-content">
            <section class="hero-section">
                <div class="container">
                    <h1>Welcome to QuizMaster</h1>
                    <p>Your online quiz management system for effective learning</p>
                    <div class="hero-buttons">
                        <a href="student-login.php" class="btn btn-primary">
                            <i class="fas fa-user-graduate"></i> Student Portal
                        </a>
                        <a href="teacher-login.php" class="btn btn-outline">
                            <i class="fas fa-chalkboard-teacher"></i> Teacher Portal
                        </a>
                    </div>
                </div>
            </section>

            <section class="container">
                <div class="features-section">
                    <div class="feature-card">
                        <i class="fas fa-user-graduate"></i>
                        <h3>For Students</h3>
                        <p>Access quizzes, take tests, and view your performance scores</p>
                    </div>
                    <div class="feature-card">
                        <i class="fas fa-chalkboard-teacher"></i>
                        <h3>For Teachers</h3>
                        <p>Create quizzes, add questions, and monitor student performance</p>
                    </div>
                    <div class="feature-card">
                        <i class="fas fa-stopwatch"></i>
                        <h3>Timed Quizzes</h3>
                        <p>Automatic timers with auto-submit when time expires</p>
                    </div>
                    <div class="feature-card">
                        <i class="fas fa-shield-alt"></i>
                        <h3>Secure Testing</h3>
                        <p>Anti-cheating features to ensure fair assessment</p>
                    </div>
                </div>

                <div class="form-container form-container_large mt-4">
                    <div class="form-header">
                        <h2>Get Started</h2>
                        <p>Choose your path to begin</p>
                    </div>
                    <div class="quiz-grid">
                        <div class="quiz-card">
                            <div class="quiz-card-header">
                                <h3 class="quiz-card-title">New Student?</h3>
                            </div>
                            <p class="quiz-card-info">Register to access quizzes and track your progress</p>
                            <a href="student-register.php" class="btn btn-primary btn-block">
                                <i class="fas fa-user-plus"></i> Register Now
                            </a>
                        </div>
                        <div class="quiz-card">
                            <div class="quiz-card-header">
                                <h3 class="quiz-card-title">Returning Student</h3>
                            </div>
                            <p class="quiz-card-info">Login to take quizzes and view results</p>
                            <a href="student-login.php" class="btn btn-primary btn-block">
                                <i class="fas fa-sign-in-alt"></i> Login
                            </a>
                        </div>
                        <div class="quiz-card">
                            <div class="quiz-card-header">
                                <h3 class="quiz-card-title">Teacher</h3>
                            </div>
                            <p class="quiz-card-info">Manage quizzes and view student performance</p>
                            <a href="teacher-login.php" class="btn btn-success btn-block">
                                <i class="fas fa-sign-in-alt"></i> Teacher Login
                            </a>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <footer class="footer">
            <div class="container">
                <p>&copy; 2026 QuizMaster - Online Quiz Management System</p>
            </div>
        </footer>
    </div>
</body>
</html>
