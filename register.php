<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    
    <div class="wrapper" >
        <form action="register.php" method="POST">
            
            <h1>Register</h1>
            
            <p>Enter an email: </p>

            <div class="input-box">
                <input type = "email" name = "email" placeholder="Email" required>
            </div>
            <p>Enter Username:</p>
            <div class="input-box">
                <input type="text" name="username" placeholder="Username" required>
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-user-round preview-icon"><circle cx="12" cy="8" r="5"/><path d="M20 21a8 8 0 0 0-16 0"/></svg>
            </div>
            <p>Enter Password:</p>
            <div class="input-box">
                <input type="password" name="password" placeholder="Password" required>
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-lock preview-icon"><rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
            </div>

            <button type="submit" class="btn" >Sign Up</button>

        </form>
        

    </div>


</body>
</html>