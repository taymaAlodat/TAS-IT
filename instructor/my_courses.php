
<?php
require_once __DIR__ . '/../includes/auth.php';

requireRole('instructor');

$instructorName = $_SESSION['name'] ?? 'John Smith';

$courses = [
    [
        'name' => 'Web Development',
        'code' => 'WEB101',
        'students' => 24,
        'duration' => '8 Weeks',
        'progress' => 75,
        'status' => 'In Progress',
        'color' => '#2874a6',
        'icon' => '🌐'
    ],
    [
        'name' => 'Python Programming',
        'code' => 'PYT201',
        'students' => 18,
        'duration' => '10 Weeks',
        'progress' => 60,
        'status' => 'In Progress',
        'color' => '#287a50',
        'icon' => '🐍'
    ],
    [
        'name' => 'Database Systems',
        'code' => 'DB301',
        'students' => 20,
        'duration' => '6 Weeks',
        'progress' => 85,
        'status' => 'In Progress',
        'color' => '#8b65a9',
        'icon' => '🗄️'
    ]
];

$search = $_GET['search'] ?? '';

$filteredCourses = array_filter($courses, function($course) use ($search) {
    return stripos($course['name'], $search) !== false ||
           stripos($course['code'], $search) !== false;
});
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>My Courses | TAS-IT</title>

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

.subtitle {
    color: #bdc9d6;
    font-size: 12px;
    margin-bottom: 40px;
}

.sidebar h4 {
    color: #aebdca;
    font-size: 11px;
    margin: 20px 10px 12px;
    text-transform: uppercase;
}

.sidebar a {
    display: block;
    text-decoration: none;
    color: #e0e7ef;
    padding: 13px 12px;
    border-radius: 7px;
    margin-bottom: 8px;
    font-size: 14px;
}

.sidebar a:hover,
.sidebar a.active {
    background: #3d6388;
    color: white;
}

.logout {
    position: absolute;
    bottom: 25px;
    left: 18px;
    right: 18px;
}

/* Main */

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

.profile {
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
    background: #2874a6;
    color: white;
    border-radius: 50%;
    display: flex;
    justify-content: center;
    align-items: center;
    font-weight: bold;
}

.profile strong {
    font-size: 14px;
    color: #243b55;
}

.profile small {
    display: block;
    color: #888;
    margin-top: 4px;
}

/* Statistics */

.stats {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 18px;
    margin-bottom: 28px;
}

.stat-card {
    background: white;
    padding: 22px;
    border-radius: 10px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.04);
}

.stat-card h2 {
    color: #243b55;
    font-size: 25px;
    margin-bottom: 7px;
}

.stat-card p {
    color: #888;
    font-size: 13px;
}

/* Search */

.search-box {
    background: white;
    padding: 20px;
    border-radius: 10px;
    margin-bottom: 25px;
}

.search-box form {
    display: flex;
    gap: 10px;
}

.search-box input {
    flex: 1;
    padding: 12px 15px;
    border: 1px solid #ddd;
    border-radius: 7px;
    outline: none;
    font-size: 14px;
}

.search-box input:focus {
    border-color: #2874a6;
}

.search-box button {
    background: #2874a6;
    color: white;
    border: none;
    padding: 12px 22px;
    border-radius: 7px;
    cursor: pointer;
}

.search-box button:hover {
    background: #243b55;
}

/* Courses */

.section-title {
    color: #243b55;
    font-size: 20px;
    margin-bottom: 18px;
}

.courses-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
}

.course-card {
    background: white;
    border-radius: 11px;
    padding: 23px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.04);
    border: 1px solid #edf0f3;
}

.course-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}

.course-icon {
    width: 48px;
    height: 48px;
    background: #eaf2f8;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
}

.status {
    color: #24845a;
    background: #e6f5ed;
    padding: 7px 10px;
    border-radius: 20px;
    font-size: 11px;
}

.course-card h3 {
    color: #243b55;
    font-size: 18px;
    margin-bottom: 7px;
}

.course-code {
    color: #999;
    font-size: 12px;
    margin-bottom: 20px;
}

.course-info {
    display: flex;
    justify-content: space-between;
    border-top: 1px solid #eee;
    padding-top: 15px;
    margin-bottom: 18px;
}

.info-item p {
    color: #999;
    font-size: 11px;
    margin-bottom: 6px;
}

.info-item strong {
    color: #243b55;
    font-size: 13px;
}

.progress-info {
    display: flex;
    justify-content: space-between;
    color: #777;
    font-size: 12px;
    margin-bottom: 9px;
}

.progress-bar {
    width: 100%;
    height: 7px;
    background: #edf0f3;
    border-radius: 10px;
    overflow: hidden;
    margin-bottom: 20px;
}

.progress {
    height: 100%;
    border-radius: 10px;
}

.details-btn {
    display: block;
    text-align: center;
    text-decoration: none;
    background: #243b55;
    color: white;
    padding: 11px;
    border-radius: 7px;
    font-size: 13px;
    transition: 0.3s;
}

.details-btn:hover {
    background: #2874a6;
}

.no-results {
    background: white;
    padding: 30px;
    border-radius: 10px;
    color: #777;
    text-align: center;
}

/* Responsive */

@media(max-width: 900px) {
    .courses-grid {
        grid-template-columns: 1fr;
    }
}

@media(max-width: 700px) {
    .sidebar {
        width: 65px;
        padding: 20px 8px;
    }

    .logo {
        font-size: 13px;
    }

    .subtitle, .sidebar h4, .sidebar a span {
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

    .stats {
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

    <a href="dashboard.php">📊 <span>Dashboard</span></a>

    <a href="my_courses.php" class="active">📚 <span>My Courses</span></a>

    <a href="attendance.php">📋 <span>Attendance</span></a>

    <h4>Account</h4>

    <a href="../index.php" class="logout">↪ <span>Logout</span></a>

</div>


<!-- Main Content -->

<div class="main">

    <!-- Header -->

    <div class="header">

        <div>
            <h1>My Courses</h1>
            <p>Manage and monitor all your assigned courses.</p>
        </div>

        <div class="profile">

            <div class="avatar">I</div>

            <div>
                <strong><?php echo htmlspecialchars($instructorName); ?></strong>
                <small>Instructor</small>
            </div>

        </div>

    </div>


    <!-- Statistics -->

    <div class="stats">

        <div class="stat-card">
            <h2><?php echo count($courses); ?></h2>
            <p>Total Courses</p>
        </div>

        <div class="stat-card">
            <h2><?php echo array_sum(array_column($courses, 'students')); ?></h2>
            <p>Total Enrolled Students</p>
        </div>

        <div class="stat-card">
            <h2><?php echo count(array_filter($courses, function($course) {
                return $course['status'] == 'In Progress';
            })); ?></h2>
            <p>Active Courses</p>
        </div>

    </div>


    <!-- Search -->

    <div class="search-box">

        <form method="GET">

            <input
                type="text"
                name="search"
                placeholder="Search by course name or code..."
                value="<?php echo htmlspecialchars($search); ?>"
            >

            <button type="submit">Search</button>

        </form>

    </div>


    <!-- Course Cards -->

    <h2 class="section-title">All Courses</h2>

    <div class="courses-grid">

        <?php if (count($filteredCourses) > 0): ?>

            <?php foreach ($filteredCourses as $course): ?>

                <div class="course-card">

                    <div class="course-top">

                        <div class="course-icon">
                            <?php echo $course['icon']; ?>
                        </div>

                        <span class="status">
                            <?php echo $course['status']; ?>
                        </span>

                    </div>

                    <h3>
                        <?php echo htmlspecialchars($course['name']); ?>
                    </h3>

                    <p class="course-code">
                        Course Code: <?php echo $course['code']; ?>
                    </p>

                    <div class="course-info">

                        <div class="info-item">
                            <p>Students</p>
                            <strong><?php echo $course['students']; ?></strong>
                        </div>

                        <div class="info-item">
                            <p>Duration</p>
                            <strong><?php echo $course['duration']; ?></strong>
                        </div>

                    </div>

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

                    <a href="attendance.php" class="details-btn">
                        View Details →
                    </a>

                </div>

            <?php endforeach; ?>

        <?php else: ?>

            <div class="no-results">
                No courses found. Try another search.
            </div>

        <?php endif; ?>

    </div>

</div>

</body>
</html>
