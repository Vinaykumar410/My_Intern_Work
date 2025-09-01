<?php include '../includes/header.php'; 
require_once '../config/db.php';?>
<?php

// Fetch all courses
$stmt = $pdo->query("SELECT * FROM courses ORDER BY created_at DESC");
$courses = $stmt->fetchAll(PDO::FETCH_ASSOC);


?>
<style>
     table { width: 100%; border-collapse: collapse; margin-top: 20px; }
     th, td { padding: 10px; border: 1px solid #ccc; text-align: left; }
</style>
<h2>All Courses</h2>
        <table>
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Description</th>
                    <th>PDF</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($courses as $course): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($course['title']); ?></td>
                        <td><?php echo htmlspecialchars($course['description']); ?></td>
                        <td><a href="<?php echo $course['pdf_path']; ?>" target="_blank">View PDF</a></td>
                       
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
