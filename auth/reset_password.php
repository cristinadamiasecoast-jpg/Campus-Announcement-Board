<?php
session_start();
require_once "../includes/db_connect.php";

$message = "";

// Ensure token is provided
if (!isset($_GET['token']) || empty($_GET['token'])) {
    $message = "❌ Invalid or missing token.";
} else {
    $token = $_GET['token'];

    // Check if token exists and is not expired
    $sql = "SELECT * FROM users WHERE reset_token = ? AND reset_expires > NOW() LIMIT 1";
    $stmt = $conn->prepare($sql);

    if ($stmt) {
        $stmt->bind_param("s", $token);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();

            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                $password = trim($_POST['password']);
                $confirm  = trim($_POST['confirm']);

                if ($password !== $confirm) {
                    $message = "❌ Passwords do not match.";
                } elseif (strlen($password) < 6) {
                    $message = "❌ Password must be at least 6 characters.";
                } else {
                    // Hash new password
                    $hashed = password_hash($password, PASSWORD_DEFAULT);

                    // Update password & clear reset token
                    $update = $conn->prepare("UPDATE users 
                                              SET password = ?, reset_token = NULL, reset_expires = NULL 
                                              WHERE id = ?");
                    $update->bind_param("si", $hashed, $user['id']);

                    if ($update->execute()) {
                        $message = "✅ Your password has been reset. Redirecting to login...";
                        header("refresh:3;url=login.php"); // auto-redirect in 3s
                    } else {
                        $message = "❌ Failed to reset password. Please try again.";
                    }
                }
            }
        } else {
            $message = "❌ This reset link is invalid or has expired.";
        }
    } else {
        $message = "❌ Database error: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Reset Password</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="auth">
<div class="container">
    <h2>Reset Password</h2>
    <?php if (!empty($message)) echo "<p class='msg'>$message</p>"; ?>

    <?php if (isset($user)) : ?>
    <form method="POST">
        <input type="password" name="password" placeholder="New Password" required>
        <input type="password" name="confirm" placeholder="Confirm Password" required>
        <button type="submit">Reset Password</button>
    </form>
    <?php endif; ?>

    <p>Back to <a href="login.php">Login</a></p>
</div>
</body>
</html>
