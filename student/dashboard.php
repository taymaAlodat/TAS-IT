
<?php
session_start();

// Student name (will come from login later)
$studentName = $_SESSION['student_name'] ?? 'Student';

// TTemporary courses (until database is ready)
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

    <style>

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: #f4f6f9;
        }

        /* Sidebar */
        .sidebar {
            width: 220px;
            height: 100vh;
            background-color: #243b55;
            position: fixed;
            padding: 20px;
            box-sizing: border-box;
            color: white;
        }

        .sidebar h2 {
            text-align: center;
            margin-bottom: 40px;
        }

        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 13px;
            margin-bottom: 10px;
            border-radius: 5px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background-color: #3d6388;
        }

        /* Main content */
        .main {
            margin-left: 220px;
            padding: 30px;
        }

        .welcome {
            background-color: white;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 25px;
        }

        .welcome h1 {
            color: #243b55;
        }

        /* Statistics cards */
        .cards {
            display: flex;
            gap: 20px;
            margin-bottom: 30px;
        }

        .card {
            background-color: white;
            padding: 20px;
            border-radius: 10px;
            flex: 1;
            text-align: center;
        }

        .card h2 {
            color: #2874a6;
            font-size: 30px;
        }

        /* Courses section */
        .courses {
            background-color: white;
            padding: 25px;
            border-radius: 10px;
        }

        .course {
            padding: 15px;
            border-bottom: 1px solid #ddd;
        }

        .status {
            color: #287a50;
            font-weight: bold;
        }

        /* Mobile design */
        @media (max-width: 700px) {
            .sidebar {
                width: 150px;
            }

            .main {
                margin-left: 150px;
                padding: 15px;
            }

            .cards {
                flex-direction: column;
            }
        }

    </style>
</head>

<body>

    <!-- Sidebar -->
    <div class="sidebar">

        <h2>Training Center</h2>

        <a href="dashboard.php" class="active">Dashboard</a>

        <a href="my_courses.php">My Courses</a>

        <a href="profile.php">My Profile</a>

        <a href="../index.php">Home</a>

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
