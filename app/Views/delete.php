<?php
session_start();

// تأكيد إن المستخدم مسجّل دخول
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    die("❌ Access Denied!");
}

if (!empty($_GET['file'])) {
    $file = basename($_GET['file']);
    $path = "uploads/" . $file;

    if (file_exists($path)) {
        unlink($path);
        echo "<script>alert('🗑 File deleted successfully!'); window.location='index.php';</script>";
    } else {
        echo "<script>alert('⚠️ File not found!'); window.location='index.php';</script>";
    }
} else {
    header("Location: index.php");
    exit;
}
?>
