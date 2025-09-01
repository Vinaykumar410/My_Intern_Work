<?php
include '../includes/header.php';
require_once '../config/db.php';

$user_id = $_SESSION['user_id'];

// Fetch all courses
$courses = $pdo->query("SELECT * FROM courses ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);

// Fetch enrolled course IDs
$enrolledStmt = $pdo->prepare("SELECT course_id FROM enrollments WHERE user_id = ?");
$enrolledStmt->execute([$user_id]);
$enrolledIds = $enrolledStmt->fetchAll(PDO::FETCH_COLUMN);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Available Courses</title>
    <link rel="stylesheet" href="../includes/courses.css">
    <script>
        function searchCourses() {
            let input = document.getElementById("searchBar").value.toLowerCase();
            let courseCards = document.getElementsByClassName("course-card");

            for (let i = 0; i < courseCards.length; i++) {
                let title = courseCards[i].getElementsByTagName("h3")[0].innerText.toLowerCase();
                let desc = courseCards[i].getElementsByTagName("p")[0].innerText.toLowerCase();
                if (title.includes(input) || desc.includes(input)) {
                    courseCards[i].style.display = "block";
                } else {
                    courseCards[i].style.display = "none";
                }
            }
        }
    </script>
</head>
<body>
<div class="container">
    <h2>Available Courses</h2>
    <input type="text" id="searchBar" onkeyup="searchCourses()" placeholder="🔍 Search courses..." class="search-input">

    <div class="courses-wrapper">
        <!-- Enrolled Courses -->
        <div class="courses-column">
            <h3>✅ Enrolled Courses</h3>
            <?php foreach ($courses as $course): ?>
                <?php if (in_array($course['course_id'], $enrolledIds)): ?>
                    <div class="course-card">
                        <h3><?= htmlspecialchars($course['title']) ?></h3>
                        <p><?= htmlspecialchars($course['description']) ?></p>
                        <button disabled>✅ Enrolled</button>
                    </div>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>

        <!-- Not Enrolled Courses -->
        <div class="courses-column">
            <h3>📘 Not Enrolled Courses</h3>
            <?php foreach ($courses as $course): ?>
                <?php if (!in_array($course['course_id'], $enrolledIds)): ?>
                    <div class="course-card">
                        <h3><?= htmlspecialchars($course['title']) ?></h3>
                        <p><?= htmlspecialchars($course['description']) ?></p>
                        <a href="enroll.php?course_id=<?= $course['course_id'] ?>" class="btn">Enroll</a>
                    </div>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
    </div>
</div>
</body>
</html>
