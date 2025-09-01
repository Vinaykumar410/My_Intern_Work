<?php
require_once "../config/db.php";
session_start();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $user_id = $_SESSION['user_id'];
    $course_id = $_POST['course_id'];

    // Update course status to completed
    $stmt = $pdo->prepare("UPDATE progress SET status = 'completed' WHERE user_id = ? AND course_id = ?");
    if ($stmt->execute([$user_id, $course_id])) {
        echo "success";
    } else {
        echo "error";
    }
}
?>
