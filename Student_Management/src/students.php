<?php
// src/students.php - View all students
require_once '../config.php';
require_once '../includes/Auth.php';
require_once '../includes/Student.php';

$auth = new Auth($conn);

if (!$auth->isLoggedIn()) {
    header('Location: login.php');
    exit();
}

$student = new Student($conn);
$result = $student->getAll();
$students = [];

while ($row = $result->fetch_assoc()) {
    $students[] = $row;
}

$search = isset($_GET['search']) ? $_GET['search'] : '';
if (!empty($search)) {
    $result = $student->search($search);
    $students = [];
    while ($row = $result->fetch_assoc()) {
        $students[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Students - Student Management System</title>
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

        .search-box {
            display: flex;
            gap: 10px;
        }

        .search-box input {
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }

        .search-box button {
            padding: 10px 20px;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 600;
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

        .empty-state {
            text-align: center;
            padding: 40px;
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
        <div class="header">
            <h1>Students Management</h1>
            <div style="display: flex; gap: 15px;">
                <form method="GET" class="search-box">
                    <input type="text" name="search" placeholder="Search students..." value="<?php echo htmlspecialchars($search); ?>">
                    <button type="submit">Search</button>
                </form>
                <?php if ($auth->getCurrentUser()['role'] === 'admin' || $auth->getCurrentUser()['role'] === 'teacher'): ?>
                    <a href="add_student.php" class="btn-add">Add New Student</a>
                <?php endif; ?>
            </div>
        </div>

        <?php if (count($students) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Status</th>
                    <th>Enrollment Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($students as $student): ?>
                <tr>
                    <td><?php echo htmlspecialchars($student['id']); ?></td>
                    <td><?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name']); ?></td>
                    <td><?php echo htmlspecialchars($student['email']); ?></td>
                    <td><?php echo htmlspecialchars($student['phone']); ?></td>
                    <td><span style="background: #d4edda; padding: 5px 10px; border-radius: 3px; color: #155724;"><?php echo htmlspecialchars($student['status']); ?></span></td>
                    <td><?php echo htmlspecialchars($student['enrollment_date']); ?></td>
                    <td>
                        <div class="action-buttons">
                            <a href="view_student.php?id=<?php echo $student['id']; ?>" class="btn-small btn-view">View</a>
                            <?php if ($auth->getCurrentUser()['role'] === 'admin' || $auth->getCurrentUser()['role'] === 'teacher'): ?>
                                <a href="edit_student.php?id=<?php echo $student['id']; ?>" class="btn-small btn-edit">Edit</a>
                                <a href="delete_student.php?id=<?php echo $student['id']; ?>" class="btn-small btn-delete" onclick="return confirm('Are you sure?');">Delete</a>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php else: ?>
        <div class="empty-state">
            <p>No students found. <?php if ($auth->getCurrentUser()['role'] === 'admin' || $auth->getCurrentUser()['role'] === 'teacher'): ?><a href="add_student.php">Add one now</a><?php endif; ?></p>
        </div>
        <?php endif; ?>
    </div>
</body>
</html>
