<?php
require_once "../includes/auth_check.php";
require_once "../includes/db_connect.php";

if ($_SESSION['role'] !== 'user') {
    header("Location: ../admin/dashboard.php");
    exit();
}

// Fetch the latest 3 announcements
$sql = "SELECT * FROM announcements ORDER BY created_at DESC LIMIT 3";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>User Dashboard</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="user-theme">

    <div class="dashboard-container">
        <!-- Sidebar -->
        <div class="sidebar">
            <h2>User Panel</h2>
            <a href="dashboard.php" class="active">🏠 Dashboard</a>
            <a href="view_announcements.php">📢 View Announcements</a>
            <a href="../auth/logout.php">🚪 Logout</a>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <h1>Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?> 🎉</h1>
            <p>Email: <?php echo htmlspecialchars($_SESSION['email']); ?></p>

            <div class="card">
                <h3>📢 Latest Announcements</h3>
                <?php if ($result && $result->num_rows > 0): ?>
                    <ul style="list-style: none; padding-left: 0;">
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <li style="margin-bottom: 15px;">
                                <strong><?php echo htmlspecialchars($row['title']); ?></strong><br>
                                <small><?php echo htmlspecialchars($row['created_at']); ?></small><br>
                                <p>
                                    <?php 
                                        $content = $row['content'];
                                        $short = (strlen($content) > 100) ? substr($content, 0, 100) . "..." : $content;
                                        echo nl2br(htmlspecialchars($short)); 
                                    ?>
                                </p>
                            </li>
                        <?php endwhile; ?>
                    </ul>
                    <a href="view_announcements.php" class="btn">🔎 View All Announcements</a>
                <?php else: ?>
                    <p>No announcements available right now.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>
