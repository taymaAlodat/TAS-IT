<?php
require_once "../includes/db_connection.php";
require_once "../includes/auth.php";
requireRole('admin');

if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
    header("Location: manage_users.php");
    exit();
}
$users = $pdo->query("SELECT * FROM users ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head><meta charset="UTF-8"><title>إدارة المستخدمين</title>
<link rel="stylesheet" href="../style.css">
<style>
body{background:#f4f6f9;font-family:Arial}
.admin-box{background:#0f2b4c;color:white;padding:20px;border-radius:12px;margin:20px}
table{background:white;width:calc(100% - 40px);margin:20px;border-collapse:collapse;border-radius:12px;overflow:hidden}
th{background:#0f2b4c;color:white;padding:12px}
td{padding:12px;text-align:center;border-bottom:1px solid #eee}
.btn{background:#f5a623;color:#0f2b4c;padding:8px 16px;border-radius:8px;text-decoration:none;font-weight:bold}
.del{color:red;text-decoration:none;font-weight:bold}
</style>
</head>
<body>
<?php include "../includes/header.php"; ?>
<div class="admin-box"><h1>إدارة المستخدمين</h1></div>
<table><tr><th>الاسم</th><th>الايميل</th><th>الدور</th><th>حذف</th></tr>
<?php foreach ($users as $u): ?>
<tr><td><?php echo $u['name']; ?></td><td><?php echo $u['email']; ?></td><td><?php echo $u['role']; ?></td>
<td><a class="del" href="?delete=<?php echo $u['id']; ?>" onclick="return confirm('متأكد؟')">حذف</a></td></tr>
<?php endforeach; ?>
</table>
<div style="margin:20px"><a class="btn" href="dashboard.php">رجوع للوحة المدير</a></div>
<?php include "../includes/footer.php"; ?>
</body></html>
