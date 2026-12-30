
<?php

require_once __DIR__ . '/includes/auth.php';

if (!empty($_SESSION['user_id'])) {
    redirectByRole($_SESSION['role'] ?? '');
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | TAS IT</title>

    <link rel="stylesheet" href="style.css">
</head>

<body class="auth-page">

    <main class="wrapper">

        <a class="brand" href="index.php">
            TAS <span>IT</span>
        </a>

        <h1>Welcome Back</h1>
        <p class="auth-subtitle">Log in to your account</p>

        <?php if (isset($_GET['registered'])): ?>
            <div class="message success">
                Account created successfully. You can log in now.
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['error'])): ?>
            <div class="message error">
                Incorrect email or password. Please try again.
            </div>
        <?php endif; ?>

        <form action="login.php" method="POST">

            <label for="email">Email</label>

            <div class="input-box">
                <input id="email" type="email" name="email" placeholder="name@example.com" autocomplete="username" required>
            </div>

            <label for="password">Password</label>

            <div class="input-box">
                <input id="password" type="password" name="password" placeholder="Password" autocomplete="current-password" required >
            </div>

            <button type="submit" class="btn" > Log In </button>

        </form>

        <p class="auth-foot"> Don't have an account? <a href="account_info.php">Create one</a>
        </p>

    </main>

</body>
</html>
