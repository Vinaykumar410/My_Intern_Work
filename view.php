
<?php
session_start();
require_once 'config/db.php';

if (!isset($_SESSION['user_id']) || !isset($_GET['course_id'])) {
    die("Unauthorized access.");
}

$user_id = $_SESSION['user_id'];
$course_id = $_GET['course_id'];

// ✅ Update progress to 'completed'
$stmt = $pdo->prepare("UPDATE progress SET status = 'completed' WHERE user_id = ? AND course_id = ?");
$stmt->execute([$user_id, $course_id]);

// ✅ Get the PDF path
$stmt = $pdo->prepare("SELECT pdf_path FROM courses WHERE course_id = ?");
$stmt->execute([$course_id]);
$course = $stmt->fetch(PDO::FETCH_ASSOC);

if ($course && file_exists($course['pdf_path'])) {
    header("Location: " . $course['pdf_path']);
    exit;
} else {
    echo "PDF not found.";
}
?>
