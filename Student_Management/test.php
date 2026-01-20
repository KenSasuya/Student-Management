<?php
// test.php - System Diagnostics
session_start();

$diagnostics = array(
    'PHP Version' => phpversion(),
    'PHP Extensions' => array(),
    'MySQL Connection' => 'Testing...',
    'Database' => 'Testing...',
    'Tables' => 'Testing...',
);

// Check extensions
$required_extensions = ['mysqli', 'session', 'json'];
foreach ($required_extensions as $ext) {
    $diagnostics['PHP Extensions'][$ext] = extension_loaded($ext) ? '✓ Loaded' : '✗ Missing';
}

// Test MySQL Connection
require_once 'config.php';

if ($conn->connect_error) {
    $diagnostics['MySQL Connection'] = '✗ Failed: ' . $conn->connect_error;
} else {
    $diagnostics['MySQL Connection'] = '✓ Connected';
    
    // Test Database
    $db_list = $conn->query("SHOW DATABASES LIKE 'student_management'");
    if ($db_list && $db_list->num_rows > 0) {
        $diagnostics['Database'] = '✓ Exists';
        
        // Test Tables
        $tables = $conn->query("SHOW TABLES");
        if ($tables) {
            $table_count = $tables->num_rows;
            $required_tables = 6; // users, students, courses, enrollments, grades, attendance
            $diagnostics['Tables'] = "✓ Found $table_count tables (Required: $required_tables)";
            
            // List all tables
            $diagnostics['Tables List'] = array();
            $tables = $conn->query("SHOW TABLES");
            while ($row = $tables->fetch_row()) {
                $diagnostics['Tables List'][] = $row[0];
            }
        }
    } else {
        $diagnostics['Database'] = '✗ Database not found. Import database.sql';
    }
}

// Test file permissions
$diagnostics['File Permissions'] = array(
    'config.php' => file_exists('config.php') ? '✓ Readable' : '✗ Missing',
    'includes/' => is_dir('includes') ? '✓ Exists' : '✗ Missing',
    'src/' => is_dir('src') ? '✓ Exists' : '✗ Missing',
    'public/' => is_dir('public') ? '✓ Exists' : '✗ Missing',
);

// Test session
$_SESSION['test'] = 'working';
$diagnostics['Session'] = isset($_SESSION['test']) ? '✓ Working' : '✗ Not working';

?>
<!DOCTYPE html>
<html>
<head>
    <title>System Diagnostics - Student Management</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
            background: #f5f5f5;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #333;
            border-bottom: 2px solid #667eea;
            padding-bottom: 10px;
        }
        .status-section {
            margin: 20px 0;
            padding: 15px;
            background: #f9f9f9;
            border-left: 4px solid #667eea;
            border-radius: 4px;
        }
        .status-section h3 {
            margin-top: 0;
            color: #333;
        }
        .status-item {
            padding: 8px 0;
            font-family: monospace;
        }
        .success { color: #28a745; font-weight: bold; }
        .error { color: #dc3545; font-weight: bold; }
        .info { color: #007bff; }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table td {
            padding: 8px;
            border-bottom: 1px solid #ddd;
        }
        table td:first-child {
            width: 40%;
            font-weight: bold;
        }
        .next-steps {
            background: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
            padding: 15px;
            border-radius: 4px;
            margin-top: 20px;
        }
        .error-box {
            background: #f8d7da;
            border: 1px solid #f5c6cb;
            color: #721c24;
            padding: 15px;
            border-radius: 4px;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>System Diagnostics - Student Management</h1>
        
        <div class="status-section">
            <h3>PHP Configuration</h3>
            <table>
                <tr>
                    <td>PHP Version</td>
                    <td><span class="info"><?php echo $diagnostics['PHP Version']; ?></span></td>
                </tr>
                <?php foreach ($diagnostics['PHP Extensions'] as $ext => $status): ?>
                <tr>
                    <td><?php echo $ext; ?></td>
                    <td><span class="<?php echo strpos($status, '✓') !== false ? 'success' : 'error'; ?>"><?php echo $status; ?></span></td>
                </tr>
                <?php endforeach; ?>
            </table>
        </div>

        <div class="status-section">
            <h3>Database Status</h3>
            <table>
                <tr>
                    <td>MySQL Connection</td>
                    <td><span class="<?php echo strpos($diagnostics['MySQL Connection'], '✓') !== false ? 'success' : 'error'; ?>"><?php echo $diagnostics['MySQL Connection']; ?></span></td>
                </tr>
                <tr>
                    <td>Database</td>
                    <td><span class="<?php echo strpos($diagnostics['Database'], '✓') !== false ? 'success' : 'error'; ?>"><?php echo $diagnostics['Database']; ?></span></td>
                </tr>
                <tr>
                    <td>Tables</td>
                    <td><span class="<?php echo strpos($diagnostics['Tables'], '✓') !== false ? 'success' : 'error'; ?>"><?php echo $diagnostics['Tables']; ?></span></td>
                </tr>
                <?php if (isset($diagnostics['Tables List'])): ?>
                <tr>
                    <td>Table List</td>
                    <td>
                        <?php foreach ($diagnostics['Tables List'] as $table): ?>
                            <span class="info"><?php echo $table; ?></span><br>
                        <?php endforeach; ?>
                    </td>
                </tr>
                <?php endif; ?>
            </table>
        </div>

        <div class="status-section">
            <h3>File Structure</h3>
            <table>
                <?php foreach ($diagnostics['File Permissions'] as $file => $status): ?>
                <tr>
                    <td><?php echo $file; ?></td>
                    <td><span class="<?php echo strpos($status, '✓') !== false ? 'success' : 'error'; ?>"><?php echo $status; ?></span></td>
                </tr>
                <?php endforeach; ?>
            </table>
        </div>

        <div class="status-section">
            <h3>Session</h3>
            <table>
                <tr>
                    <td>Session Status</td>
                    <td><span class="<?php echo strpos($diagnostics['Session'], '✓') !== false ? 'success' : 'error'; ?>"><?php echo $diagnostics['Session']; ?></span></td>
                </tr>
            </table>
        </div>

        <?php 
        $all_good = (
            strpos($diagnostics['MySQL Connection'], '✓') !== false &&
            strpos($diagnostics['Database'], '✓') !== false &&
            strpos($diagnostics['Session'], '✓') !== false
        );
        ?>

        <?php if ($all_good): ?>
        <div class="next-steps">
            <strong>✓ All Systems Ready!</strong><br><br>
            You can now:<br>
            1. Go to <a href="public/index.html">Home Page</a><br>
            2. <a href="src/login.php">Login</a> with admin/admin123<br>
            3. Start using the system!
        </div>
        <?php else: ?>
        <div class="error-box">
            <strong>✗ Issues Found</strong><br><br>
            Please fix the errors above before using the system.<br><br>
            <strong>Common Solutions:</strong>
            <ul>
                <li>Make sure MySQL is running (check XAMPP Control Panel)</li>
                <li>Import database.sql using phpMyAdmin (http://localhost/phpmyadmin/)</li>
                <li>Verify config.php has correct database credentials</li>
                <li>Restart Apache and MySQL services</li>
            </ul>
        </div>
        <?php endif; ?>
    </div>
</body>
</html>
