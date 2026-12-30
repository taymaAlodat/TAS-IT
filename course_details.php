<?php
$courses = [
'python'=>['Python Programming','Programming','8 Weeks','Ahmad Ali','Learn Python fundamentals, data structures, problem solving and build practical projects.'],
'web'=>['Web Development','Web Development','10 Weeks','Sara Mohammed','Learn HTML, CSS, JavaScript and PHP to create responsive, interactive websites.'],
'java'=>['Java Programming','Programming','8 Weeks','Omar Khaled','Learn object-oriented programming and build applications using Java.'],
'database'=>['Database Management','Database','6 Weeks','Lina Ahmad','Learn SQL, database design, relationships, normalization and database management.'],
'cybersecurity'=>['Cybersecurity Fundamentals','Cybersecurity','7 Weeks','Khaled Sami','Explore network security, common cyber threats and techniques for protecting systems.'],
'uiux'=>['UI/UX Design','Design','5 Weeks','Noor Hassan','Learn user interface and user experience design and create user-friendly interfaces.']
];
$key=$_GET['course']??'';
$course=$courses[$key]??null;
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0"><title>Course Details | TAS IT</title><link rel="stylesheet" href="homepage.css"><link rel="stylesheet" href="courses.css"></head><body>
<header class="site-header"><nav class="navbar"><a class="logo" href="homepage.php">TAS <span>IT</span></a><div class="nav-links"><a href="homepage.php">Home</a><a class="active" href="courses.php">Courses</a><a href="homepage.php#about">About Us</a><a href="homepage.php#contact">Contact</a></div><div class="nav-actions"><a class="nav-button" href="index.php">Login</a></div></nav></header>
<main class="courses-container" style="padding-top:65px"><?php if($course): ?><article class="course-card"><div class="course-content"><p class="course-category" style="position:static;display:inline-block"><?= htmlspecialchars($course[1]) ?></p><h2 style="margin-top:20px"><?= htmlspecialchars($course[0]) ?></h2><p class="course-description" style="min-height:0"><?= htmlspecialchars($course[4]) ?></p><div class="course-info"><p><strong>Instructor:</strong> <?= htmlspecialchars($course[3]) ?></p><p><strong>Duration:</strong> <?= htmlspecialchars($course[2]) ?></p></div><a class="learn-more" href="index.php">Log in to get started</a></div></article><?php else: ?><h1>Course not found</h1><?php endif; ?><p style="margin-top:24px"><a class="text-link" href="courses.php">← Back to all courses</a></p></main></body></html>
