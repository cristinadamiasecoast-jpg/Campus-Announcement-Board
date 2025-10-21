<?php
require_once "../includes/auth_check.php";
require_once "../includes/db_connect.php";

if ($_SESSION['role'] !== 'admin') {
    header("Location: ../user/dashboard.php");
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
    <title>Manage Announcements</title>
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
            <h1>📋 Manage Announcements</h1>

            <!-- ✅ Success/Error Messages -->
            <?php if (isset($_GET['msg'])): ?>
                <?php if ($_GET['msg'] === "updated"): ?>
                    <p class="msg success">✅ Announcement updated successfully!</p>
                <?php elseif ($_GET['msg'] === "deleted"): ?>
                    <p class="msg success">🗑️ Announcement deleted successfully!</p>
                <?php elseif ($_GET['msg'] === "created"): ?>
                    <p class="msg success">➕ Announcement created successfully!</p>
                <?php endif; ?>
            <?php endif; ?>

            <div class="card">
                <?php if ($result && $result->num_rows > 0): ?>
                    <div class="styled-table-wrapper">
                        <table class="styled-table" role="table" aria-label="Announcements">
                            <thead>
                                <tr>
                                    <th style="width:60px">ID</th>
                                    <th style="width:240px">Title</th>
                                    <th>Content</th>
                                    <th style="width:170px">Created At</th>
                                    <th style="width:220px">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($row = $result->fetch_assoc()): 
                                    $content = $row['content'];
                                    $short = (strlen($content) > 120) ? substr($content, 0, 120) . "..." : $content;
                                ?>
                                <tr>
                                    <td><?php echo (int)$row['id']; ?></td>
                                    <td><?php echo htmlspecialchars($row['title']); ?></td>
                                    <td><?php echo htmlspecialchars($short); ?></td>
                                    <td><?php echo htmlspecialchars($row['created_at']); ?></td>
                                    <td class="actions">
                                        <a class="btn-view" href="view_announcement.php?id=<?php echo $row['id']; ?>">👁 View</a>
                                        <a class="btn-edit" href="edit_announcement.php?id=<?php echo $row['id']; ?>">✏️ Edit</a>
                                        <a class="btn-delete" href="delete_announcement.php?id=<?php echo $row['id']; ?>"
                                           onclick="return confirm('Are you sure you want to delete this announcement?');">🗑️ Delete</a>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p>No announcements found. <a href="create_announcement.php">Create one now</a>.</p>
                <?php endif; ?>
            </div>

        </div>
    </div>
</body>
</html>
