<?php
session_start();
require_once "../includes/db_connect.php";

// Load PHPMailer
require __DIR__ . '/../vendor/autoload.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// ✅ Show PHP errors while testing
error_reporting(E_ALL);
ini_set('display_errors', 1);

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name     = trim($_POST['name']);
    $email    = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role     = "user"; // default role
    $token    = bin2hex(random_bytes(50)); // verification token

    // Insert new user with is_verified = 0
    $sql  = "INSERT INTO users (name, email, password, role, is_verified, verification_token) 
             VALUES (?, ?, ?, ?, 0, ?)";
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        die("SQL Prepare Error: " . $conn->error);
    }

    $stmt->bind_param("sssss", $name, $email, $password, $role, $token);

    if ($stmt->execute()) {
        // ✅ Correct verification link with /Campus_announcement/
        $verifyLink = "http://campus-announcement-board.infinityfreeapp.com/Campus_announcement/auth/verify.php?token=" . $token;

        // Send email using PHPMailer
        $mail = new PHPMailer(true);
        try {
            // Server settings
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'agosto.kerubin23@gmail.com';   // 👉 your Gmail
            $mail->Password   = 'wyeo rmsy xhjg rdpw';          // 👉 your Gmail App Password
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;

            // Recipients
            $mail->setFrom('agosto.kerubin23@gmail.com', 'Campus Announcement Board');
            $mail->addAddress($email, $name);

            // Content
            $mail->isHTML(true);
            $mail->Subject = "Verify Your Email Address";
            $mail->Body    = "Hi $name,<br><br>
                              Thanks for registering! Please verify your email by clicking the link below:<br><br>
                              <a href='$verifyLink'>$verifyLink</a><br><br>
                              If you didn’t create this account, just ignore this email.";

            $mail->send();
            $message = "✅ Registration successful! Please check your email to verify your account.";
        } catch (Exception $e) {
            $message = "⚠️ Registration successful, but email could not be sent. Error: {$mail->ErrorInfo}";
        }

    } else {
        $message = "❌ SQL Execute Error: " . $stmt->error;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="/Campus_announcement/assets/css/style.css">
</head>
<body class="auth">
    <div class="container">
        <h2>User Registration</h2>
        <?php if (!empty($message)) echo "<p class='msg'>$message</p>"; ?>
        <form method="POST">
            <input type="text" name="name" placeholder="Full Name" required>
            <input type="email" name="email" placeholder="Email Address" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Register</button>
        </form>
        <p>Already have an account? <a href="login.php">Login here</a></p>
    </div>
</body>
</html>
