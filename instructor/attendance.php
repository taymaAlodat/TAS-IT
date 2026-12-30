
<?php
require_once __DIR__ . '/../includes/auth.php';

requireRole('instructor');

$instructorName = $_SESSION['name'] ?? 'John Smith';

$courses = [
    'WEB101' => 'Web Development',
    'PYT201' => 'Python Programming',
    'DB301' => 'Database Systems'
];

$students = [
    ['id' => 'ST001', 'name' => 'Ahmed Ali', 'email' => 'ahmed@email.com'],
    ['id' => 'ST002', 'name' => 'Sara Khaled', 'email' => 'sara@email.com'],
    ['id' => 'ST003', 'name' => 'Omar Hassan', 'email' => 'omar@email.com'],
    ['id' => 'ST004', 'name' => 'Lina Ahmad', 'email' => 'lina@email.com'],
    ['id' => 'ST005', 'name' => 'Yousef Samir', 'email' => 'yousef@email.com'],
    ['id' => 'ST006', 'name' => 'Noor Ibrahim', 'email' => 'noor@email.com']
];

$selectedCourse = $_POST['course'] ?? $_GET['course'] ?? 'WEB101';
$selectedDate = $_POST['date'] ?? $_GET['date'] ?? date('Y-m-d');

if (!isset($courses[$selectedCourse])) {
    $selectedCourse = 'WEB101';
}

$attendanceSaved = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_attendance'])) {

    $records = [];

    foreach ($students as $student) {
        $id = $student['id'];
        $records[$id] = $_POST['attendance'][$id] ?? 'Absent';
    }

    $_SESSION['attendance_records'][$selectedCourse][$selectedDate] = $records;

    $attendanceSaved = true;
}

$savedRecords = $_SESSION['attendance_records'][$selectedCourse][$selectedDate] ?? [];

$counts = ['Present' => 0, 'Absent' => 0, 'Late' => 0];

foreach ($students as $student) {
    $status = $savedRecords[$student['id']] ?? 'Present';

    if (isset($counts[$status])) {
        $counts[$status]++;
    }
}

$totalStudents = count($students);
$attendanceRate = $totalStudents > 0
    ? round(($counts['Present'] + $counts['Late']) / $totalStudents * 100)
    : 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Attendance | TAS-IT</title>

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
    grid-template-columns: repeat(4, 1fr);
    gap: 18px;
    margin-bottom: 25px;
}

.stat-card {
    background: white;
    padding: 21px;
    border-radius: 10px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.04);
}

.stat-card .icon {
    font-size: 22px;
    margin-bottom: 12px;
}

.stat-card h2 {
    color: #243b55;
    font-size: 25px;
    margin-bottom: 6px;
}

.stat-card p {
    color: #888;
    font-size: 13px;
}

/* Filters */

.filter-section {
    background: white;
    padding: 22px;
    border-radius: 10px;
    margin-bottom: 25px;
}

.filter-section h2 {
    color: #243b55;
    font-size: 18px;
    margin-bottom: 18px;
}

.filters {
    display: grid;
    grid-template-columns: 1fr 1fr auto;
    gap: 15px;
    align-items: end;
}

.filter-group label {
    display: block;
    color: #555;
    font-size: 13px;
    margin-bottom: 8px;
}

.filter-group select,
.filter-group input {
    width: 100%;
    padding: 12px;
    border: 1px solid #ddd;
    border-radius: 7px;
    outline: none;
    background: white;
}

.filter-group select:focus,
.filter-group input:focus {
    border-color: #2874a6;
}

.filter-btn {
    background: #2874a6;
    color: white;
    border: none;
    padding: 12px 22px;
    border-radius: 7px;
    cursor: pointer;
}

.filter-btn:hover {
    background: #243b55;
}

/* Attendance Table */

.attendance-section {
    background: white;
    padding: 24px;
    border-radius: 10px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.04);
}

.section-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}

.section-header h2 {
    color: #243b55;
    font-size: 19px;
}

.section-header p {
    color: #888;
    font-size: 12px;
    margin-top: 6px;
}

.table-wrapper {
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 650px;
}

th {
    background: #f4f6f9;
    color: #555;
    font-size: 12px;
    text-align: left;
    padding: 15px 12px;
}

td {
    padding: 16px 12px;
    border-bottom: 1px solid #eee;
    font-size: 13px;
}

.student-name {
    color: #243b55;
    font-weight: bold;
}

.student-email {
    color: #999;
    font-size: 11px;
    margin-top: 5px;
}

.student-id {
    color: #777;
}

.status-select {
    padding: 9px 10px;
    border: 1px solid #ddd;
    border-radius: 6px;
    font-size: 12px;
    cursor: pointer;
    background: white;
}

.status-select:focus {
    outline: none;
    border-color: #2874a6;
}

.save-btn {
    background: #243b55;
    color: white;
    border: none;
    padding: 12px 25px;
    border-radius: 7px;
    cursor: pointer;
    font-size: 13px;
    margin-top: 22px;
}

.save-btn:hover {
    background: #2874a6;
}

.success-message {
    background: #e6f5ed;
    color: #24845a;
    padding: 13px 16px;
    border-radius: 7px;
    margin-bottom: 20px;
    font-size: 13px;
}

@media(max-width: 1000px) {
    .stats {
        grid-template-columns: repeat(2, 1fr);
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

    .header {
        align-items: flex-start;
        gap: 12px;
        flex-direction: column;
    }

    .stats {
        grid-template-columns: 1fr 1fr;
    }

    .filters {
        grid-template-columns: 1fr;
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

    <a href="my_courses.php">📚 <span>My Courses</span></a>

    <a href="attendance.php" class="active">📋 <span>Attendance</span></a>

    <h4>Account</h4>

    <a href="../index.php" class="logout">↪ <span>Logout</span></a>

</div>


<!-- Main Content -->

<div class="main">

    <!-- Header -->

    <div class="header">

        <div>
            <h1>Attendance</h1>
            <p>Track and manage student attendance.</p>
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
            <div class="icon">👨‍🎓</div>
            <h2><?php echo $totalStudents; ?></h2>
            <p>Total Students</p>
        </div>

        <div class="stat-card">
            <div class="icon">✓</div>
            <h2><?php echo $counts['Present']; ?></h2>
            <p>Present Students</p>
        </div>

        <div class="stat-card">
            <div class="icon">✕</div>
            <h2><?php echo $counts['Absent']; ?></h2>
            <p>Absent Students</p>
        </div>

        <div class="stat-card">
            <div class="icon">📊</div>
            <h2><?php echo $attendanceRate; ?>%</h2>
            <p>Attendance Rate</p>
        </div>

    </div>


    <!-- Course and Date Filter -->

    <div class="filter-section">

        <h2>Select Course and Date</h2>

        <form method="GET" class="filters">

            <div class="filter-group">
                <label>Select Course</label>

                <select name="course">
                    <?php foreach ($courses as $code => $name): ?>
                        <option value="<?php echo $code; ?>"
                            <?php echo $selectedCourse === $code ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($name); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="filter-group">
                <label>Session Date</label>

                <input type="date"
                       name="date"
                       value="<?php echo htmlspecialchars($selectedDate); ?>">
            </div>

            <button type="submit" class="filter-btn">
                Load Students
            </button>

        </form>

    </div>


    <!-- Attendance Table -->

    <div class="attendance-section">

        <div class="section-header">

            <div>
                <h2>Student Attendance</h2>
                <p>
                    <?php echo htmlspecialchars($courses[$selectedCourse]); ?>
                    | <?php echo htmlspecialchars($selectedDate); ?>
                </p>
            </div>

        </div>

        <?php if ($attendanceSaved): ?>
            <div class="success-message">
                ✓ Attendance has been saved successfully!
            </div>
        <?php endif; ?>


        <form method="POST">

            <input type="hidden" name="course"
                   value="<?php echo htmlspecialchars($selectedCourse); ?>">

            <input type="hidden" name="date"
                   value="<?php echo htmlspecialchars($selectedDate); ?>">

            <div class="table-wrapper">

                <table>

                    <thead>
                        <tr>
                            <th>Student ID</th>
                            <th>Student Name</th>
                            <th>Email</th>
                            <th>Attendance Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($students as $student): ?>

                            <?php
                            $currentStatus = $savedRecords[$student['id']] ?? 'Present';
                            ?>

                            <tr>

                                <td class="student-id">
                                    <?php echo $student['id']; ?>
                                </td>

                                <td class="student-name">
                                    <?php echo htmlspecialchars($student['name']); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($student['email']); ?>
                                </td>

                                <td>

                                    <select
                                        name="attendance[<?php echo $student['id']; ?>]"
                                        class="status-select">

                                        <option value="Present"
                                            <?php echo $currentStatus === 'Present' ? 'selected' : ''; ?>>
                                            Present
                                        </option>

                                        <option value="Absent"
                                            <?php echo $currentStatus === 'Absent' ? 'selected' : ''; ?>>
                                            Absent
                                        </option>

                                        <option value="Late"
                                            <?php echo $currentStatus === 'Late' ? 'selected' : ''; ?>>
                                            Late
                                        </option>

                                    </select>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

            <button type="submit" name="save_attendance" class="save-btn">
                Save Attendance
            </button>

        </form>

    </div>

</div>

</body>
</html>
