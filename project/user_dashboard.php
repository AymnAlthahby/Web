<?php
session_start();
require 'db.php';

// التحقق من تسجيل الدخول
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}

// التحقق من أن المستخدم أدمن فقط
if ($_SESSION['role'] !== 'teacher') {
    echo "<div style='padding:20px; color:red; font-weight:bold;'>❌ غير مصرح لك بالدخول إلى لوحة التحكم.</div>";
    echo "<a href='logout.php'>تسجيل الخروج</a>";
    exit;
}

// جلب جميع المستخدمين
$result = $conn->query("SELECT * FROM users");
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>لوحة تحكم الأدمن</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="text-primary">👨‍💻 لوحة تحكم المدرس</h2>
    <div>
      <span class="me-3">مرحباً، <?= $_SESSION['name'] ?> (<?= $_SESSION['role'] ?>)</span>
      <a href="logout.php" class="btn btn-outline-danger btn-sm">🚪 تسجيل الخروج</a>
    </div>
  </div>
</body>
</html>