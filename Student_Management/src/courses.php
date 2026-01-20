<?php
// src/courses.php - View all courses
require_once '../config.php';
require_once '../includes/Auth.php';
require_once '../includes/Course.php';

$auth = new Auth($conn);

if (!$auth->isLoggedIn()) {
    header('Location: login.php');
    exit();
}

$course = new Course($conn);
$result = $course->getAll();
$courses = [];

while ($row = $result->fetch_assoc()) {
    $courses[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Courses - Student Management System</title>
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

        .container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .header {
            background: white;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header h1 {
            color: #333;
        }

        .btn-add {
            background: #28a745;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            color: white;
            cursor: pointer;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
        }

        table {
            width: 100%;
            background: white;
            border-collapse: collapse;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        table th {
            background-color: #667eea;
            color: white;
            padding: 15px;
            text-align: left;
            font-weight: 600;
        }

        table td {
            padding: 15px;
            border-bottom: 1px solid #eee;
        }

        table tr:last-child td {
            border-bottom: none;
        }

        table tr:hover {
            background-color: #f9f9f9;
        }

        .action-buttons {
            display: flex;
            gap: 10px;
        }

        .btn-small {
            padding: 6px 12px;
            font-size: 12px;
            border: none;
            border-radius: 3px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            color: white;
            font-weight: 600;
        }

        .btn-edit {
            background: #28a745;
        }

        .btn-delete {
            background: #dc3545;
        }

        .btn-view {
            background: #007bff;
        }

        .empty-state {
            text-align: center;
            padding: 40px;
            color: #666;
            background: white;
            border-radius: 8px;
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
        <div class="header">
            <h1>Courses Management</h1>
            <?php if ($auth->getCurrentUser()['role'] === 'admin' || $auth->getCurrentUser()['role'] === 'teacher'): ?>
                <a href="add_course.php" class="btn-add">Add New Course</a>
            <?php endif; ?>
        </div>

        <?php if (count($courses) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Course Code</th>
                    <th>Course Name</th>
                    <th>Instructor</th>
                    <th>Semester</th>
                    <th>Credits</th>
                    <th>Enrolled / Capacity</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($courses as $c): ?>
                <tr>
                    <td><?php echo htmlspecialchars($c['course_code']); ?></td>
                    <td><?php echo htmlspecialchars($c['course_name']); ?></td>
                    <td><?php echo htmlspecialchars($c['instructor'] ?? 'N/A'); ?></td>
                    <td><?php echo htmlspecialchars($c['semester'] ?? 'N/A'); ?></td>
                    <td><?php echo htmlspecialchars($c['credits']); ?></td>
                    <td><?php echo $c['enrolled_count'] . ' / ' . $c['capacity']; ?></td>
                    <td>
                        <div class="action-buttons">
                            <a href="view_course.php?id=<?php echo $c['id']; ?>" class="btn-small btn-view">View</a>
                            <?php if ($auth->getCurrentUser()['role'] === 'admin' || $auth->getCurrentUser()['role'] === 'teacher'): ?>
                                <a href="edit_course.php?id=<?php echo $c['id']; ?>" class="btn-small btn-edit">Edit</a>
                                <a href="delete_course.php?id=<?php echo $c['id']; ?>" class="btn-small btn-delete" onclick="return confirm('Are you sure?');">Delete</a>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php else: ?>
        <div class="empty-state">
            <p>No courses found. <?php if ($auth->getCurrentUser()['role'] === 'admin' || $auth->getCurrentUser()['role'] === 'teacher'): ?><a href="add_course.php">Add one now</a><?php endif; ?></p>
        </div>
        <?php endif; ?>
    </div>
</body>
</html>
