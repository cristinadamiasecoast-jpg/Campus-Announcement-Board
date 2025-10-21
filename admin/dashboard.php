<?php
require_once "../includes/auth_check.php";
require_once "../includes/db_connect.php";

if ($_SESSION['role'] !== 'admin') {
    header("Location: ../user/dashboard.php");
    exit();
}

// Fetch latest announcements
$sql = "SELECT * FROM announcements ORDER BY created_at DESC LIMIT 5";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Admin Dashboard</title>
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
            <h1>Welcome, <?php echo $_SESSION['name']; ?> 🎉</h1>
            <p>Email: <?php echo $_SESSION['email']; ?></p>

            <div class="card">
                <h3>📢 Latest Announcements</h3>
                <?php if ($result && $result->num_rows > 0): ?>
                    <ul class="announcement-list">
                        <?php while ($row = $result->fetch_assoc()): 
                            $content = $row['content'];
                            $short = (strlen($content) > 100) ? substr($content, 0, 100) . "..." : $content;
                        ?>
                        <li>
                            <strong><?php echo htmlspecialchars($row['title']); ?></strong> 
                            <small>(<?php echo htmlspecialchars($row['created_at']); ?>)</small>
                            <p><?php echo htmlspecialchars($short); ?></p>
                            <div class="actions">
                                <a class="btn-view" href="view_announcement.php?id=<?php echo $row['id']; ?>">👁 View</a>
                                <a class="btn-edit" href="edit_announcement.php?id=<?php echo $row['id']; ?>">✏️ Edit</a>
                                <a class="btn-delete" href="delete_announcement.php?id=<?php echo $row['id']; ?>"
                                   onclick="return confirm('Are you sure you want to delete this announcement?');">🗑️ Delete</a>
                            </div>
                        </li>
                        <?php endwhile; ?>
                    </ul>
                    <a href="manage_announcements.php" class="btn">📋 Manage All Announcements</a>
                <?php else: ?>
                    <p>No announcements yet. <a href="create_announcement.php">Create one now</a>.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>
