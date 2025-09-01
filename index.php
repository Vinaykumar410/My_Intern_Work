<?php
session_start();
// require_once './config/db.php';
require './config/db.php';
$loginError = '';
$registerError = '';
$registerSuccess = '';

// Handle Login
if (isset($_POST['login'])) {
    $email = trim($_POST['login_email']);
    $password = trim($_POST['login_password']);

    if ($email && $password) {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['name'] = $user['name'];

            if ($user['role'] === 'admin') {
                header("Location: admin/dashboard.php");
            } else {
                header("Location: student/courses.php");
            }
            exit;
        } else {
            $loginError = "Invalid email or password.";
        }
    } else {
        $loginError = "Please fill in all login fields.";
    }
}

// Handle Registration
if (isset($_POST['register'])) {
    $name = trim($_POST['reg_name']);
    $email = trim($_POST['reg_email']);
    $password = trim($_POST['reg_password']);

    if ($name && $email && $password) {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);

        if ($stmt->fetch()) {
            $registerError = "Email already registered.";
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'student')");

            if ($stmt->execute([$name, $email, $hashedPassword])) {
                $registerSuccess = "Registration successful. You can now log in.";
            } else {
                $registerError = "Registration failed. Try again.";
            }
        }
    } else {
        $registerError = "Please fill in all registration fields.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login & Register</title>
    <link rel="stylesheet" href="./includes/index.css">
    <style>
        /* .error-message {
            color: red;
            font-size: 14px;
            margin-top: 3px;
        } */
    </style>
</head>
<body>
    <h1>Online Course Platform</h1>
    <div class="class1">
        <div class="container">
            <!-- Login Form -->
            <div id="loginForm">
                <h2>Login</h2>
                <?php if ($loginError): ?><p class="message"><?php echo $loginError; ?></p><?php endif; ?>
                <form method="POST" autocomplete="off">
                    <label>Email</label>
                    <input type="email" name="login_email" placeholder="Email" required>
                    <label>Password</label>
                    <input type="password" name="login_password" placeholder="Password" required>
                    <button type="submit" name="login">Login</button>
                </form>
                <span class="toggle-link" onclick="showRegister()">New user? Register here</span>
            </div>

            <!-- Register Form -->
            <div id="registerForm" style="display: none;">
                <h2>Register</h2>
                <?php if ($registerError): ?><p class="message"><?php echo $registerError; ?></p><?php endif; ?>
                <?php if ($registerSuccess): ?><p class="message success"><?php echo $registerSuccess; ?></p><?php endif; ?>
                <form method="POST" onsubmit="return validateRegisterForm()" autocomplete="off">
                    <label>Full Name</label>
                    <input type="text" name="reg_name" placeholder="Full Name"  id="name">
                    <div id="nameError" class="error-message"></div>

                    <label>Email</label>
                    <input type="email" name="reg_email" placeholder="Email"  id="email">
                    <div id="emailError" class="error-message"></div>

                    <label>Password</label>
                    <input type="password" name="reg_password" placeholder="Password"  id="password">
                    <div id="passwordError" class="error-message"></div>

                    <button type="submit" name="register">Register</button>
                </form>
                <span class="toggle-link" onclick="showLogin()">Already registered? Login here</span>
            </div>
        </div>
    </div>

    <script src="./includes/validate.js"></script>
    
</body>
</html>
