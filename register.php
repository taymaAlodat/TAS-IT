<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/includes/db_connection.php';
require_once __DIR__ . '/includes/auth.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = $_SESSION['name'] ?? '';
    $phone = $_SESSION['phone'] ?? '';
    $major = $_SESSION['major'] ?? '';
    $address = $_SESSION['address'] ?? '';

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if ($name === '' || $phone === '' || $major === '' || $address === '') {
        $error = 'Please complete your personal information first.';
    }
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8) {
        $error = 'Enter a valid email. Password must be at least 8 characters.';
    }
    elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    }
    else {

        $check = $pdo->prepare('SELECT id FROM users WHERE email = :email');
        $check->execute(['email' => $email]);

        if ($check->fetch()) {
            $error = 'This email is already registered. Please log in.';
        }
        else {

            $hash = password_hash($password, PASSWORD_DEFAULT);

            $insert = $pdo->prepare("
                INSERT INTO users
                (name, email, password, role, phone, major, address)
                VALUES
                (:name, :email, :password, 'student', :phone, :major, :address)
            ");

            $insert->execute([
                'name' => $name,
                'email' => $email,
                'password' => $hash,
                'phone' => $phone,
                'major' => $major,
                'address' => $address
            ]);

            unset(
                $_SESSION['name'],
                $_SESSION['phone'],
                $_SESSION['major'],
                $_SESSION['address']
            );

            header('Location: index.php?registered=1');
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account | TAS IT</title>
    <link rel="stylesheet" href="style.css">
</head>

<body class="auth-page">
    <main class="wrapper">
        <a class="brand" href="index.php">TAS <span>IT</span></a>

        <h1>Create Account</h1>
        <p class="auth-subtitle">Join TAS IT Training Center</p>

        <?php if ($error): ?>
            <div class="message error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form action="register.php" method="POST">

            <label for="email">Email</label>
            <div class="input-box">
                <input id="email" type="email" name="email" placeholder="name@example.com" required>
            </div>

            <label for="password">Password</label>
            <div class="input-box">
                <input id="password" type="password" name="password" placeholder="At least 8 characters" minlength="8" required>
            </div>

            <label for="confirm_password">Confirm password</label>
            <div class="input-box">
                <input id="confirm_password" type="password" name="confirm_password" placeholder="Repeat password" minlength="8" required>
            </div>

            <button class="btn" type="submit">Create Account</button>
        </form>

        <p class="auth-foot">Already have an account? <a href="index.php">Log in</a></p>
    </main>
</body>
</html>
