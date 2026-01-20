<?php
// src/dashboard.php - Dashboard page
require_once '../config.php';
require_once '../includes/Auth.php';

$auth = new Auth($conn);

// Check if user is logged in
if (!$auth->isLoggedIn()) {
    header('Location: login.php');
    exit();
}

$user = $auth->getCurrentUser();

// Get statistics
$student_query = "SELECT COUNT(*) as count FROM students";
$student_result = $conn->query($student_query);
$student_count = $student_result->fetch_assoc()['count'];

$course_query = "SELECT COUNT(*) as count FROM courses";
$course_result = $conn->query($course_query);
$course_count = $course_result->fetch_assoc()['count'];

$enrollment_query = "SELECT COUNT(*) as count FROM enrollments WHERE status = 'enrolled'";
$enrollment_result = $conn->query($enrollment_query);
$enrollment_count = $enrollment_result->fetch_assoc()['count'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Student Management System</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f5f5;
        }

        nav {
            background: #333;
            color: white;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        nav h2 {
            margin: 0;
        }

        nav ul {
            list-style: none;
            display: flex;
            gap: 30px;
        }

        nav a {
            color: white;
            text-decoration: none;
            font-weight: 500;
        }

        nav a:hover {
            color: #667eea;
        }

        .logout-btn {
            background: #dc3545;
            padding: 8px 16px;
            border-radius: 5px;
            border: none;
            color: white;
            cursor: pointer;
            font-weight: 600;
        }

        .logout-btn:hover {
            background: #c82333;
        }

        .container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .header {
            background: white;
            padding: 30px;
            border-radius: 8px;
            margin-bottom: 30px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .header h1 {
            color: #333;
            margin-bottom: 10px;
        }

        .user-info {
            color: #666;
            font-size: 14px;
        }

        .dashboard {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 8px;
            border-left: 4px solid #667eea;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .card h3 {
            color: #333;
            margin-bottom: 15px;
            font-size: 14px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .card-value {
            font-size: 36px;
            font-weight: bold;
            color: #667eea;
            margin-bottom: 10px;
        }

        .card-label {
            color: #666;
            font-size: 12px;
        }

        .actions {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .actions h2 {
            color: #333;
            margin-bottom: 20px;
        }

        .actions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
        }

        .action-btn {
            padding: 15px;
            border: none;
            border-radius: 5px;
            background: #667eea;
            color: white;
            cursor: pointer;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }

        .action-btn:hover {
            background: #764ba2;
            transform: translateY(-2px);
        }

        .action-btn.secondary {
            background: #28a745;
        }

        .action-btn.secondary:hover {
            background: #218838;
        }
    </style>
</head>
<body>
    <nav>
        <h2>Student Management System</h2>
        <ul>
            <li><a href="students.php">Students</a></li>
            <li><a href="courses.php">Courses</a></li>
            <li><?php echo htmlspecialchars($user['username']); ?> (<?php echo htmlspecialchars($user['role']); ?>)</li>
        </ul>
        <form method="POST" action="logout.php" style="margin: 0;">
            <button type="submit" class="logout-btn">Logout</button>
        </form>
    </nav>

    <div class="container">
        <div class="header">
            <h1>Welcome, <?php echo htmlspecialchars($user['username']); ?>!</h1>
            <div class="user-info">
                <p>Email: <?php echo htmlspecialchars($user['email']); ?></p>
                <p>Role: <?php echo ucfirst(htmlspecialchars($user['role'])); ?></p>
            </div>
        </div>

        <div class="dashboard">
            <div class="card">
                <h3>Total Students</h3>
                <div class="card-value"><?php echo $student_count; ?></div>
                <div class="card-label">Registered students in system</div>
            </div>

            <div class="card">
                <h3>Total Courses</h3>
                <div class="card-value"><?php echo $course_count; ?></div>
                <div class="card-label">Available courses</div>
            </div>

            <div class="card">
                <h3>Active Enrollments</h3>
                <div class="card-value"><?php echo $enrollment_count; ?></div>
                <div class="card-label">Current enrollments</div>
            </div>
        </div>

        <div class="actions">
            <h2>Quick Actions</h2>
            <div class="actions-grid">
                <a href="students.php" class="action-btn">View Students</a>
                <a href="courses.php" class="action-btn">View Courses</a>
                <?php if ($user['role'] === 'admin' || $user['role'] === 'teacher'): ?>
                    <a href="add_student.php" class="action-btn secondary">Add Student</a>
                    <a href="add_course.php" class="action-btn secondary">Add Course</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>
