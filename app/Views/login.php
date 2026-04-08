<?php
session_start();

$user = "BOBFAHAD"; // اسم المستخدم
$pass = "ehabbebo1234";     // الباسورد - غيره براحتك

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if ($username === $user && $password === $pass) {
        $_SESSION['logged_in'] = true;
        header("Location: index.php");
        exit;
    } else {
        $error = "❌ اسم المستخدم أو كلمة المرور غير صحيحة!";
    }
}
?>
<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>تسجيل الدخول - ABUFAHAD File Server</title>
<style>
    body { background:#111; color:#fff; font-family:Arial; text-align:center; padding:50px; }
    form { background:#222; padding:20px; display:inline-block; border-radius:10px; }
    input { padding:10px; margin:5px; border:none; border-radius:5px; background:#333; color:#fff; }
    button { padding:10px 20px; background:#28a745; color:#fff; border:none; border-radius:5px; cursor:pointer; }
</style>
</head>
<body>
<h2>🔐 تسجيل الدخول</h2>
<form method="POST">
    <input type="text" name="username" placeholder="اسم المستخدم" required><br>
    <input type="password" name="password" placeholder="كلمة المرور" required><br>
    <button type="submit">دخول</button>
</form>
<?php if (!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>
</body>
</html>
