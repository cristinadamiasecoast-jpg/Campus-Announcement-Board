<?php
require_once "../includes/auth_check.php";
require_once "../includes/db_connect.php";

if ($_SESSION['role'] !== 'user') {
    header("Location: ../admin/dashboard.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: view_announcements.php");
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
    <title><?php echo htmlspecialchars($announcement['title']); ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="user-theme">
    <div class="dashboard-container">
        <!-- Sidebar -->
        <div class="sidebar">
            <h2>User Panel</h2>
            <a href="dashboard.php">🏠 Dashboard</a>
            <a href="view_announcements.php" class="active">📢 View Announcements</a>
            <a href="../auth/logout.php">🚪 Logout</a>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <h1>📢 <?php echo htmlspecialchars($announcement['title']); ?></h1>
            <div class="card">
                <p><strong>Created At:</strong> <?php echo htmlspecialchars($announcement['created_at']); ?></p>
                <p><?php echo nl2br(htmlspecialchars($announcement['content'])); ?></p>
            </div>
            <a href="view_announcements.php" class="btn">⬅ Back to Announcements</a>
        </div>
    </div>
</body>
</html>
