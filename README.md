# Online Quiz Management System

A complete web-based Quiz Management System built with HTML, CSS, JavaScript, PHP, and MySQL.

## Project Overview

This is a full-featured quiz management system designed for educational purposes, suitable for mini projects and final year presentations.

### User Roles:
- **Student**: Can register, login, take quizzes, and view results
- **Teacher**: Can create quizzes, add questions, manage quizzes, and view student performance

### Key Features:
- Session-based authentication
- Timed quizzes with auto-submit
- Anti-cheating features (tab switching detection, right-click disabled, etc.)
- Instant result display
- Performance tracking with detailed stats (attempted, correct, incorrect, positive score)
- Negative marking support
- Quiz results protected from back-button access
- Right-click/copy-paste shows warning instead of auto-submit

## Technology Stack

- **Frontend**: HTML5, CSS3, JavaScript
- **Backend**: PHP (Core)
- **Database**: MySQL

## Project Structure

```
quiz-site/
├── config/
│   └── db.php              # Database connection
├── css/
│   └── style.css           # Stylesheet
├── js/
│   ├── timer.js          # Timer functionality
│   └── quiz-security.js  # Anti-cheating features
├── Pages/
│   ├── student-dashboard.php
│   ├── teacher-dashboard.php
│   ├── create-quiz.php
│   ├── add-questions.php
│   ├── manage-quizzes.php
│   ├── quiz-take.php
│   ├── quiz-result.php
│   ├── student-performance.php
│   └── logout.php
├── home.php              # Home page
├── student-login.php       # Student login
├── student-register.php    # Student registration
├── teacher-login.php      # Teacher login
├── database.sql          # Database schema
├── index.php           # Redirect
└── logout.php          # Logout handler
```

## Installation Instructions (XAMPP)

### Step 1: Install XAMPP
1. Download XAMPP from [https://www.apachefriends.org](https://www.apachefriends.org)
2. Install XAMPP with default settings
3. Make sure Apache and MySQL are selected

### Step 2: Setup Project
1. Navigate to `C:\xampp\htdocs`
2. Create a new folder named `quiz-site`
3. Extract all project files into `quiz-site` folder

### Step 3: Import Database
1. Open XAMPP Control Panel
2. Click "Admin" next to MySQL (or go to http://localhost/phpmyadmin)
3. Click on "Import" tab
4. Click "Choose File" and select `database.sql`
5. Click "Go" button

The database `quiz_db` will be created with all tables.

### Step 4: Configure Database (if needed)
1. Open `config/db.php` in a text editor
2. Verify these settings:
```php
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'quiz_db');
```

### Step 5: Run the Project
1. Open XAMPP Control Panel
2. Start Apache
3. Start MySQL
4. Open your browser and go to: `http://localhost/quiz-site/home.php`

## Test Accounts

### Teacher Account (Pre-created):
- Email: `teacher@quiz.com`
- Password: `password123`

### Student Accounts (Pre-created):
- Email: `john@example.com`
- Password: `password123`

OR: Register a new student account through the registration form.

## How to Use

### For Teachers:
1. Login with teacher credentials
2. Click "Create Quiz" to create a new quiz
3. Set quiz name and timer duration
4. Add questions to the quiz (MCQ format)
5. View "Student Performance" to see all results

### For Students:
1. Register a new account (or use existing)
2. Login with student credentials
3. View available quizzes on dashboard
4. Click "Start Quiz" to begin
5. Accept the warning and answer questions
6. Submit manually or wait for auto-submit
7. View instant results

## Security Features

- Timer countdown with auto-submit
- Right-click disabled (shows warning, no auto-submit)
- Tab switching detection → auto-submit
- Page refresh detection → auto-submit
- Copy/Cut/Paste disabled (shows warning, no auto-submit)
- Back button prevention after quiz submission
- Keyboard shortcuts disabled

## Database Tables

- `students`: Student accounts
- `teachers`: Teacher accounts
- `quizzes`: Quiz definitions
- `questions`: Quiz questions
- `results`: Student results

## Requirements to Run

- XAMPP (or any PHP + MySQL setup)
- PHP 7.0 or higher
- MySQL 5.0 or higher
- Web browser (Chrome, Firefox, etc.)

## Troubleshooting

### Issue: "Connection failed" error
**Solution**: Make sure MySQL is running in XAMPP Control Panel

### Issue: "Table doesn't exist" error
**Solution**: Re-import the database.sql file

### Issue: Login not working
**Solution**: Check that sessions are enabled in php.ini

## Video Demo

This project is suitable for:
- College mini project
- Final year project
- Learning PHP and MySQL
- Understanding session-based authentication
- Building quiz applications

## License

This is an educational project. Feel free to modify and use for learning purposes.

---

Created for educational purposes - Online Quiz Management System