
<?php

    if ( $_SERVER["REQUEST_METHOD"] == "POST") {

        $email = $_POST['email'];
        $username = $_POST["username"];
        $password = $_POST["password"];

        echo "Username: " . htmlspecialchars($username);
        echo "<br>";

        echo "Password recived sucessfully!";
    }

    if( $user["role"] == "student") {
        header("Location: student.php/dashboard.php");
    }
    if($user["role"] == "instructor") {
        header("Location: instructor.php/dashboard.php");
    }
    if($user["role"] == "admin") {
        header("Location: admin.php/dashboard.php");
    }

    header("Location: homepage.php");
    exit();

?>

