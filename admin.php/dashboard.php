<?php
require_once "../includes/db_connection.php";
require_once "../includes/auth.php";
requireRole('admin');

$students = $pdo->query("SELECT COUNT(*) FROM users WHERE role='student'")->fetchColumn();
$instructors = $pdo->query("SELECT COUNT(*) FROM users WHERE role='instructor'")->fetchColumn();
$courses = $pdo->query("SELECT COUNT(*) FROM courses")->fetchColumn();
$enrollments = $pdo->query("SELECT COUNT(*) FROM enrollments")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>لوحة المدير - TAS-IT</title>
<link rel="stylesheet" href="../style.css">
</head>
<body>
<h1>لوحة تحكم المدير</h1>
<p>أهلاً فيك، <?php echo $_SESSION['name']; ?></p>

<div>
    <p>عدد الطلاب: <?php echo $students; ?></p>
    <p>عدد المدربين: <?php echo $instructors; ?></p>
    <p>عدد الدورات: <?php echo $courses; ?></p>
    <p>عدد التسجيلات: <?php echo $enrollments; ?></p>
</div>

<a href="manage_users.php">إدارة المستخدمين</a> |
<a href="manage_courses.php">إدارة الدورات</a> |
<a href="../index.php">الرئيسية</a>
</body>
</html>
