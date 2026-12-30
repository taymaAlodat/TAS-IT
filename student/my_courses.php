<?php
require_once __DIR__ . '/../includes/auth.php';

requireRole('student');

// Student name
$studentName = $_SESSION['name'] ?? 'Student';

// Temporary courses until database is ready
$courses = $_SESSION['student_courses'] ?? [
    [
        "name" => "Web Development",
        "instructor" => "Ahmad Ali",
        "duration" => "8 Weeks",
        "status" => "Ongoing"
    ],
    [
        "name" => "Python Programming",
        "instructor" => "Sara Omar",
        "duration" => "6 Weeks",
        "status" => "Completed"
    ],
    [
        "name" => "Database Systems",
        "instructor" => "Mohammad Khaled",
        "duration" => "5 Weeks",
        "status" => "Ongoing"
    ]
];
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Courses</title>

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

        /* Main Content */
        .main {
            margin-left: 220px;
            padding: 30px;
        }

        .header {
            background-color: white;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 25px;
        }

        .header h1 {
            color: #243b55;
        }

        /* Courses */
        .courses-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 20px;
        }

        .course-card {
            background-color: white;
            padding: 22px;
            border-radius: 10px;
            border-top: 5px solid #2874a6;
        }

        .course-card h2 {
            color: #243b55;
        }

        .course-card p {
            color: #555;
            line-height: 1.6;
        }

        .status {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 5px;
            font-weight: bold;
            background-color: #e5f4eb;
            color: #287a50;
        }

        .completed {
            background-color: #e5edf7;
            color: #2874a6;
        }

        .empty {
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            text-align: center;
        }

        /* Mobile */
        @media (max-width: 700px) {
            .sidebar {
                width: 150px;
            }

            .main {
                margin-left: 150px;
                padding: 15px;
            }
        }

    </style>
</head>

<body>

    <!-- Sidebar -->
    <div class="sidebar">

        <h2>Training Center</h2>

        <a href="dashboard.php">Dashboard</a>

        <a href="my_courses.php" class="active">My Courses</a>

        <a href="profile.php">My Profile</a>

        <a href="../index.php">Home</a>

    </div>


    <!-- Main Content -->
    <div class="main">

        <div class="header">

            <h1>My Courses</h1>

            <p>Hello, <?php echo htmlspecialchars($studentName); ?>!</p>

            <p>Here you can view all your registered courses.</p>

            <h3>
                Total Registered Courses:
                <?php echo count($courses); ?>
            </h3>

        </div>


        <!-- Course Cards -->
        <div class="courses-container">

            <?php if (count($courses) > 0) { ?>

                <?php foreach ($courses as $course) { ?>

                    <div class="course-card">

                        <h2>
                            <?php echo htmlspecialchars($course['name']); ?>
                        </h2>

                        <p>
                            <strong>Instructor:</strong>
                            <?php echo htmlspecialchars($course['instructor'] ?? 'Not assigned'); ?>
                        </p>

                        <p>
                            <strong>Duration:</strong>
                            <?php echo htmlspecialchars($course['duration'] ?? 'Not specified'); ?>
                        </p>

                        <p>
                            <strong>Status:</strong>
                        </p>

                        <?php if ($course['status'] == "Completed") { ?>

                            <span class="status completed">
                                Completed
                            </span>

                        <?php } else { ?>

                            <span class="status">
                                Ongoing
                            </span>

                        <?php } ?>

                    </div>

                <?php } ?>

            <?php } else { ?>

                <div class="empty">
                    <h2>No Courses Yet</h2>
                    <p>You have not registered for any courses yet.</p>
                </div>

            <?php } ?>

        </div>

    </div>

</body>
</html>
