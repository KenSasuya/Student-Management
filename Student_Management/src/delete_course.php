<?php
// src/delete_course.php - Delete course
require_once '../config.php';
require_once '../includes/Auth.php';
require_once '../includes/Course.php';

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

$course_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($course_id === 0) {
    header('Location: courses.php');
    exit();
}

$course = new Course($conn);
if ($course->delete($course_id)) {
    header('Location: courses.php');
    exit();
} else {
    header('Location: courses.php');
    exit();
}
?>
