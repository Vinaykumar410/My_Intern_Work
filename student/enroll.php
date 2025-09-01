<?php
include '../includes/header.php';
require_once '../config/db.php';

$user_id = $_SESSION['user_id'];

if (isset($_GET['course_id'])) {
    $course_id = $_GET['course_id'];

    $check = $pdo->prepare("SELECT * FROM enrollments WHERE user_id = ? AND course_id = ?");
    $check->execute([$user_id, $course_id]);

    if (!$check->fetch()) {
        $pdo->prepare("INSERT INTO enrollments (user_id, course_id) VALUES (?, ?)")->execute([$user_id, $course_id]);
        $pdo->prepare("INSERT INTO progress (user_id, course_id, status) VALUES (?, ?, 'not started')")->execute([$user_id, $course_id]);
    }
}

header("Location: enrolled.php");
exit;
