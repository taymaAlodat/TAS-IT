<?php
require_once __DIR__ . '/includes/auth.php';
$loggedIn = !empty($_SESSION['user_id']);
$role = $_SESSION['role'] ?? '';
$dashboard = ['student'=>'student/dashboard.php','instructor'=>'instructor/dashboard.php','admin'=>'admin.php/dashboard.php'][$role] ?? 'index.php';
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>TAS IT Training Center</title><link rel="stylesheet" href="homepage.css"></head><body>
<header class="site-header"><nav class="navbar"><a class="logo" href="homepage.php">TAS <span>IT</span></a>
<div class="nav-links"><a class="active" href="homepage.php">Home</a><a href="courses.php">Courses</a><a href="#about">About Us</a><a href="#contact">Contact</a></div>
<div class="nav-actions"><?php if($loggedIn): ?><a class="nav-outline" href="<?= htmlspecialchars($dashboard) ?>">My Dashboard</a><a class="nav-button" href="logout.php">Logout</a><?php else: ?><a class="nav-button" href="index.php">Login</a><?php endif; ?></div>
</nav></header>
<section class="hero"><div class="hero-content"><span class="eyebrow">LEARN • BUILD • GROW</span><h1>Build Your Future in Technology</h1><p>Develop practical technical skills with professional IT training programs designed to move your career forward.</p><a class="primary-btn" href="courses.php">Explore Courses</a></div></section>
<section class="about section" id="about"><h2>About TAS IT</h2><p>TAS IT Training Center provides practical learning opportunities in information technology. Our goal is to help learners build real skills and prepare for their future careers.</p></section>
<section class="courses section"><div class="section-heading"><h2>Our Courses</h2><p>Start learning with a program that matches your goals.</p></div><div class="course-container">
<article class="course-card"><span>01</span><h3>Web Development</h3><p>Learn HTML, CSS, JavaScript and PHP to build responsive websites.</p><a href="courses.php">View Course →</a></article>
<article class="course-card"><span>02</span><h3>Python Programming</h3><p>Build programming fundamentals and problem-solving skills with Python.</p><a href="courses.php">View Course →</a></article>
<article class="course-card"><span>03</span><h3>Database Management</h3><p>Understand SQL, database design and data management.</p><a href="courses.php">View Course →</a></article></div><a class="text-link" href="courses.php">View all courses</a></section>
<section class="features section"><div class="section-heading"><h2>Why Choose TAS IT?</h2></div><div class="features-container"><article class="feature"><h3>Practical Learning</h3><p>Develop skills through hands-on exercises and projects.</p></article><article class="feature"><h3>Expert Guidance</h3><p>Learn with guidance from dedicated instructors.</p></article><article class="feature"><h3>Career-Focused</h3><p>Build knowledge you can apply in real-world situations.</p></article></div></section>
<footer id="contact"><h3>TAS IT Training Center</h3><p>Building skills. Creating opportunities.</p><p>Contact: info@tasit.com</p><small>© 2026 TAS IT Training Center. All rights reserved.</small></footer>
</body></html>
