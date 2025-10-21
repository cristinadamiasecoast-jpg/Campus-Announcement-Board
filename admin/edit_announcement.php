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

// Fetch current announcement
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

// Handle form update
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);

    $update_sql = "UPDATE announcements SET title = ?, content = ? WHERE id = ?";
    $update_stmt = $conn->prepare($update_sql);
    $update_stmt->bind_param("ssi", $title, $content, $id);

    if ($update_stmt->execute()) {
        header("Location: manage_announcements.php?msg=updated");
        exit();
    } else {
        $error = "❌ Failed to update announcement.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Announcement</title>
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
        <h1>✏️ Edit Announcement</h1>
        <div class="card">
            <?php if (isset($error)) echo "<p class='msg error'>$error</p>"; ?>
            <form method="POST">
                <input type="text" name="title" value="<?php echo htmlspecialchars($announcement['title']); ?>" required>
                <textarea name="content" rows="6" required><?php echo htmlspecialchars($announcement['content']); ?></textarea>
                <button type="submit">💾 Update</button>
            </form>
        </div>
        <a href="manage_announcements.php" class="btn-delete">⬅ Cancel</a>
    </div>
</div>
</body>
</html>
