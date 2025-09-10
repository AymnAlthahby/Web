<?php
require 'db.php';

// جلب جميع المستخدمين
$result = $conn->query("SELECT * FROM users");
?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>إدارة المستخدمين</title>
</head>
<body>
    <h2>قائمة المستخدمين</h2>
    <a href="create.php">➕ إضافة مستخدم جديد</a>
    <br><br>
    <table border="1" cellpadding="5">
        <tr>
            <th>ID</th>
            <th>الاسم</th>
            <th>المستوى</th>
            <th>الهاتف</th>
            <th>العمليات</th>
        </tr>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['name'] ?></td>
            <td><?= $row['level'] ?></td>
            <td><?= $row['phone'] ?></td>
            <td>
                <a href="edit.php?id=<?= $row['id'] ?>">✏ تعديل</a> | 
                <a href="delete.php?id=<?= $row['id'] ?>" onclick="return confirm('هل أنت متأكد من الحذف؟')">🗑 حذف</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
   
</body>
</html>
