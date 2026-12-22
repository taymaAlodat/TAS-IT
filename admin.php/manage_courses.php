<?php
require_once "../includes/db_connection.php";
require_once "../includes/auth.php";
requireRole('admin');

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: manage_users.php");
    exit();
}

$users = $pdo->query("SELECT * FROM users ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head><meta charset="UTF-8"><title>إدارة المستخدمين</title></head>
<body>
<h1>إدارة المستخدمين</h1>
<a href="dashboard.php">رجوع للوحة المدير</a>
<table border="1" cellpadding="10">
<tr><th>الاسم</th><th>الايميل</th><th>الدور</th><th>حذف</th></tr>
<?php foreach ($users as $u): ?>
<tr>
    <td><?php echo $u['name']; ?></td>
    <td><?php echo $u['email']; ?></td>
    <td><?php echo $u['role']; ?></td>
    <td><a href="?delete=<?php echo $u['id']; ?>" onclick="return confirm('متأكد؟')">حذف</a></td>
</tr>
<?php endforeach; ?>
</table>
</body>
</html>
