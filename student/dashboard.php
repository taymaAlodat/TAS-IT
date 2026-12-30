
<?php
require_once __DIR__ . '/../includes/auth.php';

requireRole('student');

// Student name (will come from login later)
$studentName = $_SESSION['name'] ?? 'Student';

// Temporary courses (until database is ready)
$courses = $_SESSION['student_courses'] ?? [
    ["name" => "Web Development", "status" => "Ongoing"],
    ["name" => "Python Programming", "status" => "Completed"],
    ["name" => "Database Systems", "status" => "Ongoing"]
];

// Calculate course statistics
$totalCourses = count($courses);
$completedCourses = 0;
$ongoingCourses = 0;

foreach ($courses as $course) {
    if ($course['status'] == "Completed") {
        $completedCourses++;
    } else {
        $ongoingCourses++;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Dashboard</title>

    <link rel="stylesheet" href="dashboard.css">
</head>

<body>

    <!-- Sidebar -->
    <div class="sidebar">

        <h2>Training Center</h2>

        <a href="dashboard.php" class="active">Dashboard</a>

        <a href="my_courses.php">My Courses</a>

        <a href="profile.php">My Profile</a>

        <a href="../homepage.php">Home</a>
        
        <a href="../logout.php">Logout</a>

    </div>


    <!-- Main Content -->
    <div class="main">

        <!-- Welcome Section -->
        <div class="welcome">

            <h1>Welcome, <?php echo htmlspecialchars($studentName); ?>!</h1>

            <p>Welcome to your student dashboard.</p>

            <p>Here you can manage your courses and track your progress.</p>

        </div>


        <!-- Statistics -->
        <div class="cards">

            <div class="card">
                <h2><?php echo $totalCourses; ?></h2>
                <p>Total Courses</p>
            </div>

            <div class="card">
                <h2><?php echo $completedCourses; ?></h2>
                <p>Completed Courses</p>
            </div>

            <div class="card">
                <h2><?php echo $ongoingCourses; ?></h2>
                <p>Ongoing Courses</p>
            </div>

        </div>


        <!-- My Courses -->
        <div class="courses">

            <h2>My Courses</h2>

            <?php if (count($courses) > 0) { ?>

                <?php foreach ($courses as $course) { ?>

                    <div class="course">

                        <h3>
                            <?php echo htmlspecialchars($course['name']); ?>
                        </h3>

                        <p class="status">
                            <?php echo htmlspecialchars($course['status']); ?>
                        </p>

                    </div>

                <?php } ?>

            <?php } else { ?>

                <p>You have not registered for any courses yet.</p>

            <?php } ?>

        </div>

    </div>

</body>
</html>
