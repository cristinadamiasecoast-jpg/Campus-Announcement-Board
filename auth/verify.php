<?php
session_start();
require_once "../includes/db_connect.php";

$message = "";

// ✅ Ensure token is passed
if (isset($_GET['token']) && !empty($_GET['token'])) {
    $token = $_GET['token'];

    // Look for unverified user with this token
    $sql  = "SELECT id FROM users WHERE verification_token = ? AND is_verified = 0 LIMIT 1";
    $stmt = $conn->prepare($sql);

    if ($stmt) {
        $stmt->bind_param("s", $token);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $row = $result->fetch_assoc();
            $userId = $row['id'];

            // ✅ Mark user as verified
            $update = $conn->prepare("UPDATE users SET is_verified = 1, verification_token = NULL WHERE id = ?");
            $update->bind_param("i", $userId);

            if ($update->execute()) {
                $message = "✅ Your email has been verified! You can now <a href='login.php'>Login</a>.";
            } else {
                $message = "❌ Something went wrong while verifying. Please try again.";
            }
        } else {
            $message = "⚠️ Invalid or already used verification link.";
        }
    } else {
        $message = "❌ Database error: " . $conn->error;
    }
} else {
    $message = "⚠️ No verification token provided.";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Email Verification</title>
    <link rel="stylesheet" href="../assets/css/style.css"> <!-- fixed relative path -->
</head>
<body class="auth">
    <div class="container">
        <h2>Email Verification</h2>
        <p class="msg"><?php echo $message; ?></p>
        <p>Didn’t get the email? <a href="resend_verification.php">Resend Verification</a></p>
    </div>
</body>
</html>
