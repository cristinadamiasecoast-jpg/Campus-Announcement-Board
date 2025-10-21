<?php
session_start();
require_once "../includes/db_connect.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email    = trim($_POST['email']);
    $password = trim($_POST['password']);

    $sql  = "SELECT * FROM users WHERE email = ? LIMIT 1";
    $stmt = $conn->prepare($sql);

    if ($stmt) {
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();

            if (password_verify($password, $user['password'])) {
                if ((int)$user['is_verified'] === 0) {
                    // User not verified
                    $message = "⚠️ Please verify your email before logging in.<br>
                                <a href='resend_verification.php?email=" . urlencode($email) . "'>
                                Resend verification email</a>";
                } else {
                    // ✅ Verified user → log in
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['name']    = $user['name'];
                    $_SESSION['email']   = $user['email'];
                    $_SESSION['role']    = $user['role'];

                    if ($user['role'] === "admin") {
                        header("Location: ../admin/dashboard.php");
                    } else {
                        header("Location: ../user/dashboard.php");
                    }
                    exit();
                }
            } else {
                $message = "❌ Invalid password.";
            }
        } else {
            $message = "❌ No account found with that email.";
        }
    } else {
        $message = "❌ Database error: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="../assets/css/style.css"> <!-- fixed path -->
</head>
<body class="auth">
    <div class="container">
        <h2>Login</h2>
        <?php if (!empty($message)) echo "<p class='msg'>$message</p>"; ?>
        <form method="POST">
            <input type="email" name="email" placeholder="Email Address" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
        </form>
        <p><a href="forgot_password.php">Forgot Password?</a></p>
        <p>Don't have an account? <a href="register.php">Register</a></p>
    </div>
</body>
</html>
