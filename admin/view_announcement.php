<?php
require_once "../includes/auth_check.php";
require_once "../includes/db_connect.php";

if ($_SESSION['role'] !== 'admin') {
    header("Location: ../user/dashboard.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: manage_announcements.php");
    exit();
}

$id = intval($_GET['id']);
$sql = "SELECT * FROM announcements WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "❌ Announcement not found.";
    exit();
}

$announcement = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Announcement</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="admin-theme">
<div class="dashboard-container">
    <!-- Sidebar -->
    <div class="sidebar">
        <h2>Admin Panel</h2>
        <a href="create_announcement.php">➕ Create Announcement</a>
        <a href="manage_announcements.php" class="active">📄 Manage Announcements</a>
        <a href="../auth/logout.php">🚪 Logout</a>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <h1>📢 <?php echo htmlspecialchars($announcement['title']); ?></h1>
        <div class="card">
            <p><strong>Created At:</strong> <?php echo $announcement['created_at']; ?></p>
            <p><?php echo nl2br(htmlspecialchars($announcement['content'])); ?></p>
        </div>
        <a href="manage_announcements.php" class="btn-edit">⬅ Back to Manage Announcements</a>
    </div>
</div>
</body>
</html>
