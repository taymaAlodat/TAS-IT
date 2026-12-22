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
<head><meta charset="UTF-8"><title>إدارة الدورات</title></head>
<body>
<h1>إدارة الدورات</h1>
<a href="dashboard.php">رجوع للوحة المدير</a>

<h3>إضافة دورة جديدة</h3>
<form method="POST">
    <input type="text" name="title" placeholder="اسم الدورة" required><br><br>
    <textarea name="description" placeholder="وصف الدورة"></textarea><br><br>
    <input type="number" name="price" placeholder="السعر" step="0.01"><br><br>
    <button type="submit" name="add">إضافة</button>
</form>

<hr>
<table border="1" cellpadding="10">
<tr><th>الدورة</th><th>السعر</th><th>حذف</th></tr>
<?php foreach ($courses as $c): ?>
<tr>
    <td><?php echo $c['title']; ?></td>
    <td><?php echo $c['price']; ?></td>
    <td><a href="?delete=<?php echo $c['id']; ?>" onclick="return confirm('متأكد؟')">حذف</a></td>
</tr>
<?php endforeach; ?>
</table>
</body>
</html>
