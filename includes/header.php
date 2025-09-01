<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit;
}

$role = $_SESSION['role'];
$name = htmlspecialchars($_SESSION['name']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo ucfirst($role); ?> Panel</title>
    <!-- <link rel="stylesheet" href="../assets/css/style.css"> -->
    <style>
        body { margin: 0; font-family: Arial, sans-serif; margin:0px}
        .nav {
            background: <?php echo $role === 'admin' ? '#333' : '#007BFF'; ?>;
            padding: 10px 20px;
            color: white;
        }
        .nav a {
            color: white;
            margin-right: 15px;
            text-decoration: none;
            font-weight: bold;
        }
        .nav a:hover {
            text-decoration: underline;
        }
        .container {
            max-width: 900px;
            margin: 40px auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
    <div class="nav">
        Welcome, <?php echo $name; ?> (<?php echo ucfirst($role); ?>) |
        <?php if ($role === 'admin'): ?>
            <!-- <a href="../admin/dashboard.php">Dashboard</a> -->
            <a href="../admin/manage_courses.php">Manage Courses</a>
            <a href="../admin/manage_users.php">Manage Users</a>
        <?php else: ?>
            <a href="../student/courses.php">Courses</a>
            <a href="../student/enrolled.php">My Courses</a>
        <?php endif; ?>
        <a href="../logout.php">Logout</a>
    </div>
</body>
</html>
