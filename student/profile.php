
<?php
session_start();

// Student information (temporary data)
if (!isset($_SESSION['student_profile'])) {
    $_SESSION['student_profile'] = [
        "name" => "Student",
        "email" => "student@gmail.com",
        "phone" => "0790000000",
        "major" => "Information Technology",
        "address" => "Irbid, Jordan"
    ];
}

// Save profile information
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $_SESSION['student_profile']['name'] = $_POST['name'];
    $_SESSION['student_profile']['email'] = $_POST['email'];
    $_SESSION['student_profile']['phone'] = $_POST['phone'];
    $_SESSION['student_profile']['major'] = $_POST['major'];
    $_SESSION['student_profile']['address'] = $_POST['address'];

    $message = "Profile updated successfully!";
}

$student = $_SESSION['student_profile'];
?>

<!DOCTYPE html>
<html>
<head>

    <title>My Profile</title>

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
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 25px;
        }

        .header h1 {
            color: #243b55;
        }

        /* Profile Card */
        .profile-card {
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            max-width: 700px;
        }

        .profile-top {
            text-align: center;
            margin-bottom: 30px;
        }

        .profile-image {
            width: 100px;
            height: 100px;
            background-color: #dce8f2;
            color: #243b55;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
            margin: auto;
        }

        .profile-top h2 {
            color: #243b55;
        }

        /* Form */
        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #333;
        }

        .form-group input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
        }

        .form-group input:focus {
            outline: none;
            border-color: #2874a6;
        }

        /* Button */
        button {
            background-color: #243b55;
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 15px;
        }

        button:hover {
            background-color: #3d6388;
        }

        .message {
            color: #287a50;
            margin-bottom: 20px;
            font-weight: bold;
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

            .profile-card {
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

        <a href="my_courses.php">My Courses</a>

        <a href="profile.php" class="active">My Profile</a>

        <a href="../index.php">Home</a>

    </div>


    <!-- Main Content -->
    <div class="main">

        <div class="header">

            <h1>My Profile</h1>

            <p>View and update your personal information.</p>

        </div>


        <!-- Profile Card -->
        <div class="profile-card">

            <div class="profile-top">

                <div class="profile-image">
                    &#128100;
                </div>

                <h2>
                    <?php echo htmlspecialchars($student['name']); ?>
                </h2>

                <p>Student Account</p>

            </div>


            <?php if ($message != "") { ?>

                <p class="message">
                    <?php echo $message; ?>
                </p>

            <?php } ?>


            <!-- Edit Profile Form -->
            <form method="POST" action="profile.php">

                <div class="form-group">

                    <label>Full Name</label>

                    <input type="text" name="name"
                    value="<?php echo htmlspecialchars($student['name']); ?>"
                    required>

                </div>


                <div class="form-group">

                    <label>Email Address</label>

                    <input type="email" name="email"
                    value="<?php echo htmlspecialchars($student['email']); ?>"
                    required>

                </div>


                <div class="form-group">

                    <label>Phone Number</label>

                    <input type="text" name="phone"
                    value="<?php echo htmlspecialchars($student['phone']); ?>">

                </div>


                <div class="form-group">

                    <label>Major</label>

                    <input type="text" name="major"
                    value="<?php echo htmlspecialchars($student['major']); ?>">

                </div>


                <div class="form-group">

                    <label>Address</label>

                    <input type="text" name="address"
                    value="<?php echo htmlspecialchars($student['address']); ?>">

                </div>


                <button type="submit">Save Changes</button>

            </form>

        </div>

    </div>

</body>
</html>
