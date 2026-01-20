<?php
// src/view_course.php - View course details
require_once '../config.php';
require_once '../includes/Auth.php';
require_once '../includes/Course.php';

$auth = new Auth($conn);

if (!$auth->isLoggedIn()) {
    header('Location: login.php');
    exit();
}

$course_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($course_id === 0) {
    header('Location: courses.php');
    exit();
}

$course = new Course($conn);
$course_data = $course->getById($course_id);

if (!$course_data) {
    header('Location: courses.php');
    exit();
}

// Get enrolled students
$enrollment_query = "SELECT s.id, s.first_name, s.last_name, s.email, e.enrollment_date, e.status
                     FROM enrollments e
                     JOIN students s ON e.student_id = s.id
                     WHERE e.course_id = $course_id";
$enrollments = $conn->query($enrollment_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Course - Student Management System</title>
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

        .logout-btn {
            background: #dc3545;
            padding: 8px 16px;
            border-radius: 5px;
            border: none;
            color: white;
            cursor: pointer;
            font-weight: 600;
        }

        .container {
            max-width: 900px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }

        .card h1 {
            color: #333;
            margin-bottom: 30px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }

        .info-item {
            padding: 15px;
            background: #f9f9f9;
            border-radius: 5px;
            border-left: 3px solid #667eea;
        }

        .info-item label {
            font-weight: 600;
            color: #666;
            font-size: 12px;
            display: block;
            margin-bottom: 5px;
        }

        .info-item span {
            color: #333;
            font-size: 14px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table th {
            background-color: #667eea;
            color: white;
            padding: 12px;
            text-align: left;
        }

        table td {
            padding: 12px;
            border-bottom: 1px solid #eee;
        }

        table tr:hover {
            background-color: #f9f9f9;
        }

        .button-group {
            margin-top: 30px;
            display: flex;
            gap: 10px;
        }

        button {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
        }

        .btn-edit {
            background: #28a745;
            color: white;
        }

        .btn-edit:hover {
            background: #218838;
        }

        .btn-back {
            background: #6c757d;
            color: white;
        }

        .btn-back:hover {
            background: #5a6268;
        }

        .empty-state {
            text-align: center;
            padding: 20px;
            color: #666;
        }
    </style>
</head>
<body>
    <nav>
        <h2>Student Management System</h2>
        <ul>
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="courses.php">Courses</a></li>
        </ul>
        <form method="POST" action="logout.php" style="margin: 0;">
            <button type="submit" class="logout-btn">Logout</button>
        </form>
    </nav>

    <div class="container">
        <div class="card">
            <h1><?php echo htmlspecialchars($course_data['course_name']); ?></h1>

            <div class="info-grid">
                <div class="info-item">
                    <label>Course Code</label>
                    <span><?php echo htmlspecialchars($course_data['course_code']); ?></span>
                </div>
                <div class="info-item">
                    <label>Instructor</label>
                    <span><?php echo htmlspecialchars($course_data['instructor'] ?? 'N/A'); ?></span>
                </div>
                <div class="info-item">
                    <label>Semester</label>
                    <span><?php echo htmlspecialchars($course_data['semester'] ?? 'N/A'); ?></span>
                </div>
                <div class="info-item">
                    <label>Credits</label>
                    <span><?php echo htmlspecialchars($course_data['credits']); ?></span>
                </div>
                <div class="info-item">
                    <label>Capacity</label>
                    <span><?php echo htmlspecialchars($course_data['capacity']); ?></span>
                </div>
                <div class="info-item">
                    <label>Enrolled</label>
                    <span><?php echo htmlspecialchars($course_data['enrolled_count']); ?></span>
                </div>
            </div>

            <?php if (!empty($course_data['description'])): ?>
            <div class="info-item" style="margin-top: 20px;">
                <label>Description</label>
                <span><?php echo htmlspecialchars($course_data['description']); ?></span>
            </div>
            <?php endif; ?>

            <div class="button-group">
                <?php if ($auth->getCurrentUser()['role'] === 'admin' || $auth->getCurrentUser()['role'] === 'teacher'): ?>
                    <a href="edit_course.php?id=<?php echo $course_data['id']; ?>" class="btn-edit">Edit Course</a>
                <?php endif; ?>
                <a href="courses.php" class="btn-back">Back to Courses</a>
            </div>
        </div>

        <div class="card">
            <h2>Enrolled Students (<?php echo $enrollments->num_rows; ?>)</h2>
            <?php if ($enrollments->num_rows > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Student Name</th>
                        <th>Email</th>
                        <th>Enrollment Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($enrollment = $enrollments->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($enrollment['first_name'] . ' ' . $enrollment['last_name']); ?></td>
                        <td><?php echo htmlspecialchars($enrollment['email']); ?></td>
                        <td><?php echo htmlspecialchars($enrollment['enrollment_date']); ?></td>
                        <td><?php echo ucfirst(htmlspecialchars($enrollment['status'])); ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            <?php else: ?>
            <div class="empty-state">
                <p>No students enrolled yet.</p>
            </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
