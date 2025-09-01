<?php
include '../includes/header.php';
require_once '../config/db.php';

$user_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("
    SELECT c.course_id, c.title, c.description, c.pdf_path, p.status
    FROM courses c
    JOIN progress p ON c.course_id = p.course_id
    WHERE p.user_id = ?
");
$stmt->execute([$user_id]);
$courses = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Courses</title>
    <link rel="stylesheet" href="../includes/enrolled.css">
</head>
<body>
<div class="container">
    <h2>My Enrolled Courses</h2>
    <!-- 🔍 Search Bar -->
    <input type="text" id="searchBar" placeholder="Search your courses..." onkeyup="filterCourses()">
    <?php if (count($courses) === 0): ?>
        <p>You haven't enrolled in any courses yet.</p>
    <?php else: ?>
        <div class="courses-layout">
            <!-- Left Column -->
            <div class="left-column">
                <h3>Enrolled / In Progress</h3>
                <?php foreach ($courses as $course): ?>
                    <?php if ($course['status'] !== 'completed'): ?>
                        <div class="course-card" id="course-<?= $course['course_id'] ?>" data-title="<?= strtolower($course['title']) ?>">
                            <h3><?= htmlspecialchars($course['title']) ?></h3>
                            <p>Status: <strong class="status-text"><?= ucfirst($course['status']) ?></strong></p>
                            <p>
                                <!-- 🔹 Added onclick for DB + UI update -->
                                <a href="<?= $course['pdf_path'] ?>" target="_blank" class="btn btn-view"
                                   onclick="updateUI(<?= $course['course_id'] ?>, this)">📄 View PDF</a>
                            </p>
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
            <!-- Right Column -->
            <div class="right-column">
                <h3>Completed Courses</h3>
                <?php foreach ($courses as $course): ?>
                    <?php if ($course['status'] === 'completed'): ?>
                        <div class="course-card" id="course-<?= $course['course_id'] ?>" data-title="<?= strtolower($course['title']) ?>">
                            <h3><?= htmlspecialchars($course['title']) ?></h3>
                            <p>Status: <strong class="status-text">Completed</strong></p>
                            <p><a href="<?= $course['pdf_path'] ?>" target="_blank" class="btn btn-view">📄 View Certificate</a></p>
                            <button class="btn btn-done" disabled>✅ Completed</button>
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>
</div>
<script>
function updateUI(courseId, link) {
    let container = document.getElementById("course-" + courseId);

    // 🔹 Change status text & button
    container.querySelector(".status-text").textContent = "Completed";
    link.textContent = "📄 View Certificate";

    if (!container.querySelector("button")) {
        container.insertAdjacentHTML("beforeend", `<button class="btn btn-done" disabled>✅ Completed</button>`);
    }

    // 🔹 Move the card from left → right column instantly
    document.querySelector(".right-column").appendChild(container);

    // 🔹 Persist status in DB
    fetch("progress.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: "course_id=" + courseId
    })
    .then(res => res.text())
    .then(data => {
        if (data !== "success") {
            alert("Error saving progress in database!");
        }
    });
}

// 🔍 Search filter
function filterCourses() {
    let input = document.getElementById("searchBar").value.toLowerCase();
    let cards = document.querySelectorAll(".course-card");
    cards.forEach(card => {
        let title = card.getAttribute("data-title");
        if (title.includes(input)) {
            card.style.display = "block";
        } else {
            card.style.display = "none";
        }
    });
}
</script>
</body>
</html>
