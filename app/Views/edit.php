<?php
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['file'])) {
    die("⚠️ No file specified.");
}

$file = basename($_GET['file']);
$path = "uploads/" . $file;

if (!file_exists($path)) {
    die("❌ File not found.");
}

// ✅ عند الحفظ
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newContent = $_POST['content'];

    // ✅ تحقق من صحة JSON قبل الحفظ
    json_decode($newContent);
    if (json_last_error() !== JSON_ERROR_NONE) {
        echo "<script>alert('❌ Invalid JSON format! File NOT saved.'); window.history.back();</script>";
        exit;
    }

    // 💾 حفظ التغييرات مباشرة
    file_put_contents($path, $newContent);

    echo "<script>alert('✅ File saved successfully!'); window.location='index.php';</script>";
    exit;
}

// قراءة المحتوى الحالي
$content = htmlspecialchars(file_get_contents($path));
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit <?= htmlspecialchars($file) ?></title>
<style>
    body { background:#111; color:#fff; font-family:Arial; padding:30px; text-align:center; }
    textarea { width:90%; height:400px; background:#222; color:#0f0; border:1px solid #444; border-radius:10px; padding:10px; font-family:monospace; }
    button { margin-top:15px; padding:10px 20px; border:none; border-radius:5px; background:#28a745; color:#fff; cursor:pointer; font-size:16px; }
    a { color:#0ff; text-decoration:none; display:block; margin-top:20px; }
</style>
</head>
<body>

<h2>✏️ Editing: <?= htmlspecialchars($file) ?></h2>

<form method="POST">
    <textarea name="content"><?= $content ?></textarea><br>
    <button type="submit">💾 Save Changes</button>
</form>

<a href="index.php">⬅️ Back to Files</a>

</body>
</html>
