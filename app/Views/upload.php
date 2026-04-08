<?php
session_start();

// ✅ تفعيل عرض الأخطاء (يمكن إيقافها بعد التجربة)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// ✅ التحقق من تسجيل الدخول
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    http_response_code(403);
    echo "❌ Access Denied!";
    exit;
}

$targetDir = "uploads/";
if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);

// ✅ تحديد الامتدادات المسموح بها
$allowedExtensions = ['zip', 'json', 'txt', 'apk'];

if (!empty($_FILES['file']['name'])) {
    $fileName = basename($_FILES['file']['name']);
    $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
    $targetPath = $targetDir . $fileName;

    // ✅ التحقق من نوع الملف
    if (!in_array($fileExt, $allowedExtensions)) {
        http_response_code(415);
        echo "⚠️ الملف .$fileExt غير مسموح به.";
        exit;
    }

    // ✅ محاولة رفع الملف
    if (move_uploaded_file($_FILES['file']['tmp_name'], $targetPath)) {
        chmod($targetPath, 0644); // صلاحيات الملف بعد الرفع
        echo "✅ تم رفع الملف بنجاح!";
    } else {
        http_response_code(500);
        echo "❌ فشل في رفع الملف!";
    }
} else {
    http_response_code(400);
    echo "⚠️ لم يتم اختيار أي ملف!";
}
?>
