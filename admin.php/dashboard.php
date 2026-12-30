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
<style>
body { background: #f4f6f9; font-family: Arial; }
.admin-box { background: #0f2b4c; color: white; padding: 20px; border-radius: 12px; margin: 20px; }
.cards { display: flex; gap: 15px; margin: 20px; }
.card { background: white; padding: 20px; border-radius: 12px; flex: 1; text-align: center; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
.card b { color: #f5a623; font-size: 28px; display: block; }
.btn { background: #f5a623; color: #0f2b4c; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-weight: bold; display: inline-block; margin: 5px; }
</style>
</head>
<body>


<div class="admin-box">
<h1>لوحة تحكم المدير</h1>
<p>أهلاً فيك، <?php echo htmlspecialchars($_SESSION['name'] ?? 'Admin'); ?></p>
</div>

<div class="cards">
<div class="card"><b><?php echo $students; ?></b>عدد الطلاب</div>
<div class="card"><b><?php echo $instructors; ?></b>عدد المدربين</div>
<div class="card"><b><?php echo $courses; ?></b>عدد الدورات</div>
<div class="card"><b><?php echo $enrollments; ?></b>عدد التسجيلات</div>
</div>

<div style="margin:20px">
<a class="btn" href="manage_users.php">إدارة المستخدمين</a>
<a class="btn" href="manage_courses.php">إدارة الدورات</a>
</div>

<p style="margin:20px"><a class="btn" href="../homepage.php">Home</a><a class="btn" href="../logout.php">Logout</a></p>
</body>
</html>
