<?php

session_start();

require_once __DIR__ . "/includes/db_connection.php";
require_once __DIR__  . "/includes/auth.php";

$error='';

if ($_SERVER['REQUEST_METHOD'] == 'POST'){

    $_SESSION['name'] = trim($_POST['name'] ?? '');
    $_SESSION['phone'] = trim($_POST['phone'] ?? '');
    $_SESSION['major'] = trim($_POST['major'] ?? '');
    $_SESSION['address'] = trim($_POST['address'] ?? '');

    if(strlen($_SESSION['phone']) < 10){
        $error = "Enter a valid phone number!";
    }
    else {
        // حطيتها جوا الشرط حتى ما ينقلني للصفحة الثانية الا لما يتأكد من انه الرقم صحيح
        header("Location: register.php"); 
        exit;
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
        <a class="brand" href="account_info.php">TAS <span>IT</span></a>

        <h1>Create Account</h1>
        <p class="auth-subtitle">Join TAS IT Training Center</p>

        <?php if ($error): ?>
            <div class="message error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form action="account_info.php" method="POST">
            <label for="name">Full name</label>
            <div class="input-box">
                <input id="name" type="text" name="name" placeholder="Your full name" maxlength="100" required>
            </div>

            <label for="phone">Phone Number</label>
            <div class="input-box">
                <input id="phone" type="text" name="phone" placeholder="07XXXXXXXX" pattern="[0-9]{10}" maxlength="10" required>
            </div>

            <div class="input-box">
                <label for="Major">Choose Major</label>
                <select id="role" name="major" required>
                    <option value="" disabled selected>Choose Your Major</option>
                    <option value="Computer Science">Computer Science</option>
                    <option value="Bissuiness Information Technology">Bissuiness Information Technology</option>
                    <option value="Cyber Security">Cyber Security</option>
                    <option value="Game Development">Game Development</option>
                    <option value="Computer information Technology">Computer information Technology</option>
                    <option value="AI & Data Analysis">AI & Data Analysis</option>
                </select>
            </div>


            <label for="address">Address</label>
            <div class="input-box">
                <label for="Address">Choose city</label>
                <select id="role" name="address" required>
                    <option value="" disabled selected>Choose City</option>
                    <option value="Amman">Amman</option>
                    <option value="Irbid">Irbid</option>
                    <option value="Karak">Karak</option>
                    <option value="Maan">Maan</option>
                    <option value="Aqaba">Aqaba</option>
                    <option value="Mafrag">Mafrag</option>
                    <option value="Jarash">Jarash</option>
                    <option value="Maadaba">Maadaba</option>
                    <option value="Ajloun">Ajloun</option>
                </select>            
            </div>

            <button class="btn" type="submit">Next</button>
        </form>

        <p class="auth-foot">Already have an account? <a href="index.php">Log in</a></p>
    </main>
</body>
</html>