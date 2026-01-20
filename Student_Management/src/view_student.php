<?php
// src/view_student.php - View student details
require_once '../config.php';
require_once '../includes/Auth.php';
require_once '../includes/Student.php';

$auth = new Auth($conn);

if (!$auth->isLoggedIn()) {
    header('Location: login.php');
    exit();
}

$student_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($student_id === 0) {
    header('Location: students.php');
    exit();
}

$student = new Student($conn);
$student_data = $student->getById($student_id);

if (!$student_data) {
    header('Location: students.php');
    exit();
}

// Get enrollments
$enrollment_query = "SELECT c.*, e.enrollment_date, e.status 
                     FROM enrollments e 
                     JOIN courses c ON e.course_id = c.id 
                     WHERE e.student_id = $student_id";
$enrollments = $conn->query($enrollment_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Student - Student Management System</title>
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

        .status-badge {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .status-active {
            background: #d4edda;
            color: #155724;
        }

        .status-inactive {
            background: #f8d7da;
            color: #721c24;
        }

        .status-graduated {
            background: #d1ecf1;
            color: #0c5460;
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
            <li><a href="students.php">Students</a></li>
        </ul>
        <form method="POST" action="logout.php" style="margin: 0;">
            <button type="submit" class="logout-btn">Logout</button>
        </form>
    </nav>

    <div class="container">
        <div class="card">
            <h1><?php echo htmlspecialchars($student_data['first_name'] . ' ' . $student_data['last_name']); ?></h1>

            <div class="info-grid">
                <div class="info-item">
                    <label>Email</label>
                    <span><?php echo htmlspecialchars($student_data['email']); ?></span>
                </div>
                <div class="info-item">
                    <label>Phone</label>
                    <span><?php echo htmlspecialchars($student_data['phone'] ?? 'N/A'); ?></span>
                </div>
                <div class="info-item">
                    <label>Date of Birth</label>
                    <span><?php echo htmlspecialchars($student_data['date_of_birth'] ?? 'N/A'); ?></span>
                </div>
                <div class="info-item">
                    <label>Gender</label>
                    <span><?php echo htmlspecialchars($student_data['gender'] ?? 'N/A'); ?></span>
                </div>
                <div class="info-item">
                    <label>City</label>
                    <span><?php echo htmlspecialchars($student_data['city'] ?? 'N/A'); ?></span>
                </div>
                <div class="info-item">
                    <label>State</label>
                    <span><?php echo htmlspecialchars($student_data['state'] ?? 'N/A'); ?></span>
                </div>
                <div class="info-item">
                    <label>Zip Code</label>
                    <span><?php echo htmlspecialchars($student_data['zip_code'] ?? 'N/A'); ?></span>
                </div>
                <div class="info-item">
                    <label>Enrollment Date</label>
                    <span><?php echo htmlspecialchars($student_data['enrollment_date'] ?? 'N/A'); ?></span>
                </div>
                <div class="info-item">
                    <label>Status</label>
                    <span class="status-badge status-<?php echo htmlspecialchars($student_data['status']); ?>">
                        <?php echo ucfirst(htmlspecialchars($student_data['status'])); ?>
                    </span>
                </div>
            </div>

            <?php if (!empty($student_data['address'])): ?>
            <div class="info-item" style="margin-top: 20px;">
                <label>Address</label>
                <span><?php echo htmlspecialchars($student_data['address']); ?></span>
            </div>
            <?php endif; ?>

            <div class="button-group">
                <?php if ($auth->getCurrentUser()['role'] === 'admin' || $auth->getCurrentUser()['role'] === 'teacher'): ?>
                    <a href="edit_student.php?id=<?php echo $student_data['id']; ?>" class="btn-edit">Edit Student</a>
                <?php endif; ?>
                <a href="students.php" class="btn-back">Back to Students</a>
            </div>
        </div>

        <div class="card">
            <h2>Enrolled Courses</h2>
            <?php if ($enrollments && $enrollments->num_rows > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Course Code</th>
                        <th>Course Name</th>
                        <th>Instructor</th>
                        <th>Enrollment Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($enrollment = $enrollments->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($enrollment['course_code']); ?></td>
                        <td><?php echo htmlspecialchars($enrollment['course_name']); ?></td>
                        <td><?php echo htmlspecialchars($enrollment['instructor'] ?? 'N/A'); ?></td>
                        <td><?php echo htmlspecialchars($enrollment['enrollment_date']); ?></td>
                        <td><span class="status-badge status-<?php echo htmlspecialchars($enrollment['status']); ?>"><?php echo ucfirst(htmlspecialchars($enrollment['status'])); ?></span></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            <?php else: ?>
            <div class="empty-state">
                <p>No enrollments yet.</p>
            </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
