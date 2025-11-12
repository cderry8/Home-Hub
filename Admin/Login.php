<?php
session_start();
require '../php/config/config.php'; // Database connection

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sign up process
    if (isset($_POST['signup'])) {
        $username = htmlspecialchars($_POST['username']);
        $password = $_POST['password'];
        $confirm_password = $_POST['confirm_password'];

        if ($password !== $confirm_password) {
            $_SESSION['message'] = "Passwords do not match!";
            $_SESSION['message_type'] = "danger";
            // Don't redirect, just stay on the same page
            exit();
        }

        // Hash the password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Check if the username already exists
        $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ?");
        $stmt->execute([$username]);
        if ($stmt->rowCount() > 0) {
            $_SESSION['message'] = "Username already taken!";
            $_SESSION['message_type'] = "danger";
            // Don't redirect, just stay on the same page
            exit();
        }

        // Insert new admin into the database
        $stmt = $pdo->prepare("INSERT INTO admins (username, password) VALUES (?, ?)");
        if ($stmt->execute([$username, $hashed_password])) {
            // Signup successful
            $_SESSION['message'] = "Signup successful! You can now log in.";
            $_SESSION['message_type'] = "success";
            // Redirect to home.php after successful signup
            $_SESSION['username'] = $username;
            header("Location: home.php");
            exit();
        } else {
            $_SESSION['message'] = "Error during sign up!";
            $_SESSION['message_type'] = "danger";
            // Don't redirect, just stay on the same page
            exit();
        }
    }

    // Login process
    if (isset($_POST['login'])) {
        $username = htmlspecialchars($_POST['login_username']);
        $password = $_POST['login_password'];

        // Fetch user from the database
        $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            // Successful login
            $_SESSION['username'] = $user['username']; // Store the username in session
            $_SESSION['user_id'] = $user['id']; // You can store other details like user ID, email, etc.
            $_SESSION['message'] = "Welcome, $username!";
            $_SESSION['message_type'] = "success";
            // Redirect to home.php after successful login
            header("Location: home.php");
            exit();
        } else {
            $_SESSION['message'] = "Invalid username or password!";
            $_SESSION['message_type'] = "danger";
            // Don't redirect, just stay on the same page
            exit();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up & Login</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            background-color: black;
            color: #333;
        }
        .container {
            margin-top: 50px;
            background-color: #f7f7f7;
            padding: 30px;
            border-radius: 8px;
        }
        .form-container {
            background-color: #0ef; /* Blue color */
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .btn-primary {
            background-color: #0ef;
            border: none;
        }
        .btn-primary:hover {
            background-color: #08d;
        }
        .message {
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .message.success {
            background-color: #d4edda;
            color: #155724;
        }
        .message.danger {
            background-color: #f8d7da;
            color: #721c24;
        }
    </style>
</head>
<body>

<div class="container">
    <?php if (isset($_SESSION['message'])): ?>
        <div class="message <?= $_SESSION['message_type'] ?>">
            <?= $_SESSION['message'] ?>
        </div>
        <?php unset($_SESSION['message']); endif; ?>

    <div class="row">
        <div class="col-md-6 offset-md-3">
            <!-- Sign Up Form -->
            <!-- <div class="form-container">
                <h3 class="text-center">Sign Up</h3>
                <form action="login.php" method="POST">
                    <div class="form-group">
                        <input type="text" name="username" class="form-control" placeholder="Username" required>
                    </div>
                    <div class="form-group">
                        <input type="password" name="password" class="form-control" placeholder="Password" required>
                    </div>
                    <div class="form-group">
                        <input type="password" name="confirm_password" class="form-control" placeholder="Confirm Password" required>
                    </div>
                    <button type="submit" name="signup" class="btn btn-primary btn-block">Sign Up</button>
                </form>
            </div> -->

            <!-- Login Form -->
            <div class="form-container mt-4">
                <h3 class="text-center">Login</h3>
                <form action="login.php" method="POST">
                    <div class="form-group">
                        <input type="text" name="login_username" class="form-control" placeholder="Username" required>
                    </div>
                    <div class="form-group">
                        <input type="password" name="login_password" class="form-control" placeholder="Password" required>
                    </div>
                    <button type="submit" name="login" class="btn btn-primary btn-block">Login</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
