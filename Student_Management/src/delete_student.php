<?php
// src/delete_student.php - Delete student
require_once '../config.php';
require_once '../includes/Auth.php';
require_once '../includes/Student.php';

$auth = new Auth($conn);

if (!$auth->isLoggedIn()) {
    header('Location: login.php');
    exit();
}

$user = $auth->getCurrentUser();
if ($user['role'] !== 'admin' && $user['role'] !== 'teacher') {
    header('Location: dashboard.php');
    exit();
}

$student_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($student_id === 0) {
    header('Location: students.php');
    exit();
}

$student = new Student($conn);
if ($student->delete($student_id)) {
    header('Location: students.php');
    exit();
} else {
    header('Location: students.php');
    exit();
}
?>
