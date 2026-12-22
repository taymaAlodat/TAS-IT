<?php
require_once "../includes/db_connection.php";
require_once "../includes/auth.php";
requireRole('admin');

if (isset($_POST['add'])) {
    $stmt = $pdo->prepare("INSERT INTO courses (title, description, price) VALUES (?,?,?)");
    $stmt->execute([$_POST['title'], $_POST['description'], $_POST['price']]);
    header("Location: manage_courses.php");
    exit();
}
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM courses WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
    header("Location: manage_courses.php");
    exit();
}
$courses = $pdo->query("SELECT * FROM courses ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head><meta charset="UTF-8"><title>إدارة الدورات</title>
<link rel="stylesheet" href="../style.css">
<style>
body{background:#f4f6f9;font-family:Arial}
.admin-box{background:#0f2b4c;color:white;padding:20px;border-radius:12px;margin:20px}
.box{background:white;margin:20px;padding:20px;border-radius:12px}
input,textarea{width:100%;padding:10px;margin:5px 0;border:1px solid #ddd;border-radius:8px}
table{background:white;width:calc(100% - 40px);margin:20px;border-collapse:collapse}
th{background:#0f2b4c;color:white;padding:12px}
td{padding:12px;text-align:center;border-bottom:1px solid #eee}
.btn{background:#f5a623;color:#0f2b4c;padding:10px 20px;border-radius:8px;border:none;font-weight:bold;cursor:pointer;text-decoration:none;display:inline-block}
.del{color:red;text-decoration:none;font-weight:bold}
</style>
</head>
<body>
<?php include "../includes/header.php"; ?>
<div class="admin-box"><h1>إدارة الدورات</h1></div>
<div class="box">
<h3>إضافة دورة جديدة</h3>
<form method="POST">
<input type="text" name="title" placeholder="اسم الدورة" required>
<textarea name="description" placeholder="وصف الدورة"></textarea>
<input type="number" name="price" placeholder="السعر" step="0.01">
<button class="btn" type="submit" name="add">إضافة</button>
</form>
</div>
<table><tr><th>الدورة</th><th>السعر</th><th>حذف</th></tr>
<?php foreach ($courses as $c): ?>
<tr><td><?php echo $c['title']; ?></td><td><?php echo $c['price']; ?></td>
<td><a class="del" href="?delete=<?php echo $c['id']; ?>" onclick="return confirm('متأكد؟')">حذف</a></td></tr>
<?php endforeach; ?>
</table>
<div style="margin:20px"><a class="btn" href="dashboard.php">رجوع للوحة المدير</a></div>
<?php include "../includes/footer.php"; ?>
</body></html>
