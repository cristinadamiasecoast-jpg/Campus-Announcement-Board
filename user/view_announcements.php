<?php
require_once "../includes/auth_check.php";
require_once "../includes/db_connect.php";

if ($_SESSION['role'] !== 'user') {
    header("Location: ../admin/dashboard.php");
    exit();
}

// Fetch announcements
$sql = "SELECT * FROM announcements ORDER BY created_at DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>View Announcements</title>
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
            <h1>📢 Announcements</h1>

            <div class="card">
                <?php if ($result && $result->num_rows > 0): ?>
                    <div class="styled-table-wrapper">
                        <table class="styled-table" role="table" aria-label="Announcements">
                            <thead>
                                <tr>
                                    <th style="width:240px">Title</th>
                                    <th>Content</th>
                                    <th style="width:170px">Created At</th>
                                    <th style="width:100px">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($row = $result->fetch_assoc()): 
                                    $content = $row['content'];
                                    $short = (strlen($content) > 120) ? substr($content, 0, 120) . "..." : $content;
                                ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['title']); ?></td>
                                    <td><?php echo nl2br(htmlspecialchars($short)); ?></td>
                                    <td><?php echo htmlspecialchars($row['created_at']); ?></td>
                                    <td>
                                        <a class="btn-view" href="view_announcement.php?id=<?php echo $row['id']; ?>">👁 View</a>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p>No announcements available at the moment.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>
