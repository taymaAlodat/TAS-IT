
<?php
require_once __DIR__ . '/../includes/auth.php';

requireRole('instructor');

$instructorName = $_SESSION['name'] ?? 'John Smith';

$courses = [
    [
        'name' => 'Web Development',
        'students' => 24,
        'progress' => 75,
        'color' => '#2874a6'
    ],
    [
        'name' => 'Python Programming',
        'students' => 18,
        'progress' => 60,
        'color' => '#287a50'
    ],
    [
        'name' => 'Database Systems',
        'students' => 20,
        'progress' => 85,
        'color' => '#8b65a9'
    ]
];

$sessions = [
    ['course' => 'Web Development', 'date' => 'Dec 12, 2026', 'time' => '10:00 AM'],
    ['course' => 'Python Programming', 'date' => 'Dec 13, 2026', 'time' => '12:00 PM'],
    ['course' => 'Database Systems', 'date' => 'Dec 14, 2026', 'time' => '09:00 AM']
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Instructor Dashboard | TAS-IT</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: #f4f6f9;
    color: #333;
}

/* Sidebar */

.sidebar {
    width: 220px;
    height: 100vh;
    background: #243b55;
    color: white;
    position: fixed;
    top: 0;
    left: 0;
    padding: 30px 18px;
}

.logo {
    font-size: 23px;
    font-weight: bold;
    margin-bottom: 8px;
}

.sidebar .subtitle {
    color: #bdc9d6;
    font-size: 12px;
    margin-bottom: 40px;
}

.sidebar h4 {
    color: #aebdca;
    font-size: 11px;
    margin: 20px 10px 12px;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.sidebar a {
    display: block;
    text-decoration: none;
    color: #e0e7ef;
    padding: 13px 12px;
    border-radius: 7px;
    margin-bottom: 8px;
    font-size: 14px;
    transition: 0.3s;
}

.sidebar a:hover,
.sidebar a.active {
    background: #3d6388;
    color: white;
}

.sidebar .logout {
    position: absolute;
    bottom: 25px;
    left: 18px;
    right: 18px;
}

/* Main content */

.main {
    margin-left: 220px;
    padding: 30px;
}

/* Header */

.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
}

.header h1 {
    color: #243b55;
    font-size: 26px;
    margin-bottom: 7px;
}

.header p {
    color: #777;
    font-size: 14px;
}

.instructor-info {
    display: flex;
    align-items: center;
    gap: 12px;
    background: white;
    padding: 10px 16px;
    border-radius: 10px;
}

.avatar {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: #2874a6;
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
}

.instructor-info strong {
    color: #243b55;
    font-size: 14px;
}

.instructor-info small {
    display: block;
    color: #888;
    margin-top: 4px;
}

/* Welcome */

.welcome {
    background: linear-gradient(120deg, #243b55, #3d6388);
    color: white;
    padding: 28px;
    border-radius: 12px;
    margin-bottom: 28px;
}

.welcome h2 {
    font-size: 23px;
    margin-bottom: 10px;
}

.welcome p {
    color: #e0e8f0;
    font-size: 14px;
    line-height: 1.6;
}

/* Statistics */

.stats {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 18px;
    margin-bottom: 30px;
}

.stat-card {
    background: white;
    padding: 22px;
    border-radius: 10px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.04);
}

.stat-icon {
    width: 42px;
    height: 42px;
    background: #eaf2f8;
    color: #2874a6;
    border-radius: 9px;
    display: flex;
    justify-content: center;
    align-items: center;
    font-size: 21px;
    margin-bottom: 15px;
}

.stat-card h3 {
    font-size: 25px;
    color: #243b55;
    margin-bottom: 6px;
}

.stat-card p {
    color: #888;
    font-size: 13px;
}

/* Section */

.section {
    background: white;
    padding: 24px;
    border-radius: 10px;
    margin-bottom: 25px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.04);
}

.section-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 22px;
}

.section-header h2 {
    color: #243b55;
    font-size: 19px;
}

.section-header a {
    color: #2874a6;
    text-decoration: none;
    font-size: 13px;
    font-weight: bold;
}

/* Course cards */

.courses {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 18px;
}

.course-card {
    border: 1px solid #edf0f3;
    border-radius: 9px;
    padding: 18px;
}

.course-card h3 {
    color: #243b55;
    font-size: 16px;
    margin-bottom: 12px;
}

.course-card p {
    color: #888;
    font-size: 13px;
    margin-bottom: 15px;
}

.progress-info {
    display: flex;
    justify-content: space-between;
    font-size: 12px;
    color: #777;
    margin-bottom: 8px;
}

.progress-bar {
    height: 7px;
    background: #edf0f3;
    border-radius: 10px;
    overflow: hidden;
}

.progress {
    height: 100%;
    border-radius: 10px;
}

/* Sessions */

.session {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px 0;
    border-bottom: 1px solid #eee;
}

.session:last-child {
    border-bottom: none;
}

.session h4 {
    color: #243b55;
    font-size: 14px;
    margin-bottom: 6px;
}

.session p {
    color: #888;
    font-size: 12px;
}

.session-time {
    color: #2874a6;
    background: #eaf2f8;
    padding: 9px 12px;
    border-radius: 7px;
    font-size: 12px;
}

/* Responsive */

@media (max-width: 1000px) {
    .stats {
        grid-template-columns: repeat(2, 1fr);
    }

    .courses {
        grid-template-columns: 1fr 1fr;
    }
}

@media (max-width: 700px) {
    .sidebar {
        width: 65px;
        padding: 20px 8px;
    }

    .logo {
        font-size: 13px;
    }

    .sidebar .subtitle,
    .sidebar h4,
    .sidebar a span {
        display: none;
    }

    .sidebar a {
        text-align: center;
        font-size: 18px;
    }

    .main {
        margin-left: 65px;
        padding: 18px;
    }

    .stats,
    .courses {
        grid-template-columns: 1fr;
    }

    .header {
        align-items: flex-start;
        gap: 12px;
        flex-direction: column;
    }
}
</style>
</head>

<body>

<!-- Sidebar -->

<div class="sidebar">

    <div class="logo">TAS-IT</div>
    <p class="subtitle">Training Center</p>

    <h4>Instructor Menu</h4>

    <a href="dashboard.php" class="active">📊 <span>Dashboard</span></a>

    <a href="my_courses.php">📚 <span>My Courses</span></a>

    <a href="attendance.php">📋 <span>Attendance</span></a>
    
    <a href="../homepage.php">🏠 <span>Home</span></a>

    <h4>Account</h4>

    <a href="../logout.php" class="logout">↪ <span>Logout</span></a>

</div>


<!-- Main Content -->

<div class="main">

    <!-- Header -->

    <div class="header">

        <div>
            <h1>Dashboard</h1>
            <p>Manage your courses and track your students.</p>
        </div>

        <div class="instructor-info">
            <div class="avatar">I</div>

            <div>
                <strong><?php echo htmlspecialchars($instructorName); ?></strong>
                <small>Instructor</small>
            </div>
        </div>

    </div>


    <!-- Welcome Section -->

    <div class="welcome">

        <h2>Welcome back, <?php echo htmlspecialchars($instructorName); ?>! 👋</h2>

        <p>
            Ready for another productive day?
            Manage your courses, monitor student progress,
            and keep your classes organized.
        </p>

    </div>


    <!-- Statistics -->

    <div class="stats">

        <div class="stat-card">
            <div class="stat-icon">📚</div>
            <h3>3</h3>
            <p>My Courses</p>
        </div>

        <div class="stat-card">
            <div class="stat-icon">👨‍🎓</div>
            <h3>62</h3>
            <p>Total Students</p>
        </div>

        <div class="stat-card">
            <div class="stat-icon">📅</div>
            <h3>5</h3>
            <p>Upcoming Sessions</p>
        </div>

        <div class="stat-card">
            <div class="stat-icon">✓</div>
            <h3>92%</h3>
            <p>Average Attendance</p>
        </div>

    </div>


    <!-- My Courses -->

    <div class="section">

        <div class="section-header">
            <h2>My Courses</h2>
            <a href="my_courses.php">View All →</a>
        </div>

        <div class="courses">

            <?php foreach ($courses as $course): ?>

            <div class="course-card">

                <h3><?php echo htmlspecialchars($course['name']); ?></h3>

                <p>👨‍🎓 <?php echo $course['students']; ?> Students Enrolled</p>

                <div class="progress-info">
                    <span>Course Progress</span>
                    <span><?php echo $course['progress']; ?>%</span>
                </div>

                <div class="progress-bar">
                    <div class="progress"
                         style="width: <?php echo $course['progress']; ?>%;
                         background: <?php echo $course['color']; ?>;">
                    </div>
                </div>

            </div>

            <?php endforeach; ?>

        </div>

    </div>


    <!-- Upcoming Sessions -->

    <div class="section">

        <div class="section-header">
            <h2>Upcoming Sessions</h2>
            <a href="attendance.php">Manage Attendance →</a>
        </div>

        <?php foreach ($sessions as $session): ?>

        <div class="session">

            <div>
                <h4><?php echo htmlspecialchars($session['course']); ?></h4>
                <p>📅 <?php echo $session['date']; ?></p>
            </div>

            <div class="session-time">
                <?php echo $session['time']; ?>
            </div>

        </div>

        <?php endforeach; ?>

    </div>

</div>

</body>
</html>
