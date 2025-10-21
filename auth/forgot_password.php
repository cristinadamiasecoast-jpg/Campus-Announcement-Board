<?php
session_start();
require_once "../includes/db_connect.php";

// Load PHPMailer
require __DIR__ . '/../vendor/autoload.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);

    // Check if email exists
    $sql  = "SELECT * FROM users WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        // Generate reset token
        $token = bin2hex(random_bytes(50));

        // Save token with 1-hour expiry
        $update = $conn->prepare("UPDATE users 
                                  SET reset_token = ?, reset_expires = NOW() + INTERVAL 1 HOUR 
                                  WHERE email = ?");
        $update->bind_param("ss", $token, $email);
        $update->execute();

        // ✅ Correct reset link (include /Campus_announcement/)
        $resetLink = "http://campus-announcement-board.infinityfreeapp.com/Campus_announcement/auth/reset_password.php?token=" . $token;

        // Send email using PHPMailer
        $mail = new PHPMailer(true);
        try {
            // SMTP settings
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'agosto.kerubin23@gmail.com';   // your Gmail
            $mail->Password   = 'wyeo rmsy xhjg rdpw';          // your Gmail App Password
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;

            // Sender & recipient
            $mail->setFrom('agosto.kerubin23@gmail.com', 'Campus Announcement Board');
            $mail->addAddress($email);

            // Content
            $mail->isHTML(true);
            $mail->Subject = "Password Reset Request";
            $mail->Body    = "Hi {$user['name']},<br><br>
                              You requested to reset your password. Click the link below to reset it:<br><br>
                              <a href='$resetLink'>$resetLink</a><br><br>
                              ⚠️ This link will expire in 1 hour.<br><br>
                              If you did not request this, you can safely ignore this email.";

            $mail->send();
            $message = "✅ Reset link has been sent to your email.";
        } catch (Exception $e) {
            $message = "❌ Could not send email. Mailer Error: {$mail->ErrorInfo}";
        }
    } else {
        $message = "❌ No account found with that email.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Forgot Password</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="auth">
<div class="container">
    <h2>Forgot Password</h2>
    <?php if (!empty($message)) echo "<p class='msg'>$message</p>"; ?>
    <form method="POST">
        <input type="email" name="email" placeholder="Enter your email" required>
        <button type="submit">Send Reset Link</button>
    </form>
    <p>Back to <a href="login.php">Login</a></p>
</div>
</body>
</html>
