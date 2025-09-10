<?php
session_start();
require 'db.php';

// التحقق من تسجيل الدخول
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}
$id = intval($_GET['id']); // حماية ضد SQL Injection

$stmt = $conn->prepare("DELETE FROM users WHERE id=?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    header("Location: index.php");
    exit;
} else {
    echo "خطأ: " . $conn->error;
}
