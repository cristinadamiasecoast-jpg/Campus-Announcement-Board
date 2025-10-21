<?php
session_start();
require_once "../includes/db_connect.php";

// Load PHPMailer
require __DIR__ . '/../vendor/autoload.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$message = "";

if (isset($_GET['email']) && !empty($_GET['email'])) {
    $email = trim($_GET['email']);

    // Check if the email exists
    $sql = "SELECT * FROM users WHERE email = ? LIMIT 1";
    $stmt = $conn->prepare($sql);

    if ($stmt) {
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();

            if ((int)$user['is_verified'] === 1) {
                $message = "✅ Your account is already verified. You can <a href='login.php'>login here</a>.";
            } else {
                // Generate new token
                $token = bin2hex(random_bytes(16));

                $update = $conn->prepare("UPDATE users SET verification_token = ? WHERE email = ?");
                $update->bind_param("ss", $token, $email);
                $update->execute();

                // ✅ Correct verification link (with /Campus_announcement/)
                $verify_link = "https://campus-announcement-board.infinityfreeapp.com/Campus_announcement/auth/verify.php?token=" . $token;

                // Send email with PHPMailer
                $mail = new PHPMailer(true);
                try {
                    $mail->isSMTP();
                    $mail->Host       = 'smtp.gmail.com';
                    $mail->SMTPAuth   = true;
                    $mail->Username   = 'agosto.kerubin23@gmail.com';   // 👉 your Gmail
                    $mail->Password   = 'wyeo rmsy xhjg rdpw';          // 👉 your App Password
                    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                    $mail->Port       = 587;

                    $mail->setFrom('agosto.kerubin23@gmail.com', 'Campus Announcement Board');
                    $mail->addAddress($email, $user['name']);

                    $mail->isHTML(true);
                    $mail->Subject = "Resend Email Verification";
                    $mail->Body    = "Hi " . htmlspecialchars($user['name']) . ",<br><br>"
                                   . "Click the link below to verify your email:<br>"
                                   . "<a href='$verify_link'>$verify_link</a><br><br>"
                                   . "If you didn’t request this, please ignore this email.";

                    $mail->send();
                    $message = "📩 A new verification email has been sent to <b>$email</b>.";
                } catch (Exception $e) {
                    $message = "❌ Email could not be sent. Error: {$mail->ErrorInfo}";
                }
            }
        } else {
            $message = "❌ No account found with that email.";
        }
    } else {
        $message = "❌ Database error: " . $conn->error;
    }
} else {
    $message = "❌ Invalid request (no email provided).";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Resend Verification</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="auth">
    <div class="container">
        <h2>Resend Verification</h2>
        <p class="msg"><?= $message ?></p>
        <p><a href="login.php">⬅ Back to Login</a></p>
    </div>
</body>
</html>
