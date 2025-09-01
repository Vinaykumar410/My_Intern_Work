<?php
session_start();
require_once 'config/db.php';

if (!isset($_SESSION['user_id']) || !isset($_POST['course_id'])) {
    echo json_encode(['success' => false]);
    exit;
}

$user_id = $_SESSION['user_id'];
$course_id = $_POST['course_id'];

$stmt = $pdo->prepare("UPDATE progress SET status = 'completed' WHERE user_id = ? AND course_id = ?");
$stmt->execute([$user_id, $course_id]);

echo json_encode(['success' => true]);
?>