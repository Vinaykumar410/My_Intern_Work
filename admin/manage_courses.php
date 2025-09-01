<?php
// session_start();
require_once '../config/db.php';
require ('../includes/header.php');

// Handle course creation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_course'])) {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $pdf_path = '';

    if (!empty($_FILES['pdf']['name'])) {
        $target_dir = "../assets/pdfs/";
        $pdf_path = $target_dir . basename($_FILES["pdf"]["name"]);
        move_uploaded_file($_FILES["pdf"]["tmp_name"], $pdf_path);
    }

    $stmt = $pdo->prepare("INSERT INTO courses (title, description, pdf_path, created_by) VALUES (?, ?, ?, ?)");
    $stmt->execute([$title, $description, $pdf_path, $_SESSION['user_id']]);

    header("Location: manage_courses.php");
    exit;
}

// Handle course deletion
if (isset($_GET['delete'])) {
    $course_id = $_GET['delete'];

    // Get PDF path before deleting
    $stmt = $pdo->prepare("SELECT pdf_path FROM courses WHERE course_id = ?");
    $stmt->execute([$course_id]);
    $course = $stmt->fetch(PDO::FETCH_ASSOC);

    // Delete associated progress records
    $stmt = $pdo->prepare("DELETE FROM progress WHERE course_id = ?");
    $stmt->execute([$course_id]);

    // Delete associated enrollment records
    $stmt = $pdo->prepare("DELETE FROM enrollments WHERE course_id = ?");
    $stmt->execute([$course_id]);

    // Delete the course
    $stmt = $pdo->prepare("DELETE FROM courses WHERE course_id = ?");
    $stmt->execute([$course_id]);

    // Delete the PDF file
    if ($course && file_exists($course['pdf_path'])) {
        unlink($course['pdf_path']);
    }

    header("Location: manage_courses.php?deleted=true");
    exit;
}

// Handle course update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_course'])) {
    $course_id = $_POST['course_id'];
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $pdf_path = $_POST['existing_pdf'];

    if (!empty($_FILES['pdf']['name'])) {
        $target_dir = "../assets/pdfs/";
        $pdf_path = $target_dir . basename($_FILES["pdf"]["name"]);
        move_uploaded_file($_FILES["pdf"]["tmp_name"], $pdf_path);
    }

    $stmt = $pdo->prepare("UPDATE courses SET title = ?, description = ?, pdf_path = ? WHERE course_id = ?");
    $stmt->execute([$title, $description, $pdf_path, $course_id]);

    header("Location: manage_courses.php");
    exit;
}

// Fetch all courses
$stmt = $pdo->query("SELECT * FROM courses ORDER BY created_at DESC");
$courses = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch course to edit
$edit_course = null;
if (isset($_GET['edit'])) {
    $course_id = $_GET['edit'];
    $stmt = $pdo->prepare("SELECT * FROM courses WHERE course_id = ?");
    $stmt->execute([$course_id]);
    $edit_course = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Courses</title>
    <link rel="stylesheet" href="../includes/manage_courses.css">
</head>
<body>
    <div class="container">
        <h2><?php echo $edit_course ? 'Edit Course' : 'Add New Course'; ?></h2>

        <?php if (isset($_GET['deleted'])): ?>
            <p style="color: green;">✅ Course deleted successfully.</p>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="course_id" value="<?php echo $edit_course['course_id'] ?? ''; ?>">
            <input type="text" name="title" placeholder="Course Title" required value="<?php echo $edit_course['title'] ?? ''; ?>">
            <textarea name="description" placeholder="Course Description" required><?php echo $edit_course['description'] ?? ''; ?></textarea>
            <input type="file" name="pdf" accept=".pdf" <?php echo $edit_course ? '' : 'required'; ?>>
            <?php if ($edit_course): ?>
                <input type="hidden" name="existing_pdf" value="<?php echo $edit_course['pdf_path']; ?>">
                <button type="submit" name="update_course">Update Course</button>
                <a href="manage_courses.php">Cancel Edit</a><br>
            <?php else: ?>
                <button type="submit" name="add_course">Add Course</button>
            <?php endif; ?>
        </form>

        <h2>All Courses</h2>
        <table>
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Description</th>
                    <th>PDF</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($courses as $course): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($course['title']); ?></td>
                        <td><?php echo htmlspecialchars($course['description']); ?></td>
                        <td><a href="<?php echo $course['pdf_path']; ?>" target="_blank">View PDF</a></td>
                        <td>
                            <a href="manage_courses.php?edit=<?php echo $course['course_id']; ?>">Edit</a>
                            <a href="manage_courses.php?delete=<?php echo $course['course_id']; ?>" onclick="return confirm('Delete this course?')">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <p><a href="dashboard.php">← Back to Dashboard</a></p>
    </div>
</body>
</html>
