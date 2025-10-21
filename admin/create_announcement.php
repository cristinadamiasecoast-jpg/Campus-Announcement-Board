<?php
require_once "../includes/auth_check.php";
require_once "../includes/db_connect.php";

// Only admin can access
if ($_SESSION['role'] !== 'admin') {
    header("Location: ../user/dashboard.php");
    exit();
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title   = trim($_POST['title']);
    $content = trim($_POST['content']);

    if (!empty($title) && !empty($content)) {
        $sql  = "INSERT INTO announcements (title, content) VALUES (?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $title, $content);

        if ($stmt->execute()) {
            $message = "<p class='msg success'>✅ Announcement created successfully!</p>";
        } else {
            $message = "<p class='msg error'>❌ Error: " . $stmt->error . "</p>";
        }
    } else {
        $message = "<p class='msg error'>⚠️ All fields are required.</p>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Create Announcement</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="admin-theme">
    <div class="dashboard-container">
        <!-- Sidebar -->
        <div class="sidebar">
            <h2>Admin Panel</h2>
            <a href="dashboard.php">🏠 Dashboard</a>
            <a href="create_announcement.php">➕ Create Announcement</a>
            <a href="manage_announcements.php">📝 Manage Announcements</a>
            <a href="../auth/logout.php">🚪 Logout</a>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <h1>Create Announcement</h1>
            <?= $message; ?>

            <div class="card">
                <form method="POST">
                    <label>Title</label><br>
                    <input type="text" name="title" placeholder="Enter announcement title" required><br><br>

                    <label>Content</label><br>
                    <textarea name="content" rows="6" placeholder="Write your announcement here..." required></textarea><br><br>

                    <button type="submit">📢 Publish Announcement</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
