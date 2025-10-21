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

$sql = "DELETE FROM announcements WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    header("Location: manage_announcements.php?msg=deleted");
    exit();
} else {
    echo "❌ Failed to delete announcement.";
}
?>
