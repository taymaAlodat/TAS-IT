<?php
require_once __DIR__ . '/../includes/db_connection.php';
require_once __DIR__ . '/../includes/auth.php';

requireRole('student');

$userId = (int)$_SESSION['user_id'];
$message = '';

// Delete Account
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_account'])) {

    $password = $_POST['confirm_password'] ?? '';

    $stmt = $pdo->prepare("SELECT password FROM users WHERE id = :id");
    $stmt->execute(['id' => $userId]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {

        $delete = $pdo->prepare("DELETE FROM users WHERE id = :id");
        $delete->execute(['id' => $userId]);

        session_unset();
        session_destroy();

        header("Location: ../index.php?deleted=1");
        exit;

    } else {
        $message = "Incorrect password. Account was not deleted.";
    }
}

// عند الضغط على Save Changes: حدّث قاعدة البيانات
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['name'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $phone   = trim($_POST['phone'] ?? '');
    $major   = trim($_POST['major'] ?? '');
    $address = trim($_POST['address'] ?? '');

    $update = $pdo->prepare('
        UPDATE users
        SET name = :name, email = :email, phone = :phone, major = :major, address = :address
        WHERE id = :id
    ');
    $update->execute([
        'name'    => $name,
        'email'   => $email,
        'phone'   => $phone,
        'major'   => $major,
        'address' => $address,
        'id'      => $userId
    ]);

    // حدّث بيانات الجلسة الأساسية أيضاً
    $_SESSION['name']  = $name;
    $_SESSION['email'] = $email;

    $message = 'Profile updated successfully!';
}

// اجلب أحدث بيانات المستخدم من قاعدة البيانات لعرضها داخل الحقول
$stmt = $pdo->prepare('
    SELECT name, email, phone, major, address
    FROM users
    WHERE id = :id
    LIMIT 1
');
$stmt->execute(['id' => $userId]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$student) {
    die('User not found.');
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Profile</title>
    <link rel="stylesheet" href="profile.css">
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

                    <input type="text" name="name" value="<?php echo htmlspecialchars($student['name']); ?>" required>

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
                
                <!-- Delete Button -->
                <form method="POST" action="profile.php" onsubmit="return confirm('Are you sure you want to permanently delete your account? This action cannot be undone.');">

                    <div class="form-group">
                        <label>Enter Password to Delete Account</label>
                        <input type="password" name="confirm_password" required>
                    </div>

                    <button type="submit" name="delete_account" class="delete-btn">
                        Delete Account
                    </button>

                </form>

            </form>

        </div>

    </div>

</body>
</html>