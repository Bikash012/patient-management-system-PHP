<?php
session_start();

// Include database connection and configuration
include 'config.php';

// Initialize error array
$errors = [];

if(isset($_POST['submit'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = md5($_POST['pwd']);

    // Query to check user in user_form table
    $query = "SELECT * FROM user_form WHERE email='$email' AND password='$password'";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);

    if($row) {
        if($row['user_type'] == 'admin') {
            $_SESSION['admin_name'] = $row['id'];
            header('location: admindash.php');
            exit();
        } elseif($row['user_type'] == 'user') {
            $_SESSION['user_name'] = $row['id'];
            header('location: userdash.php');
            exit();
        }
    } else {
        // If not found in user_form table, check in add_patient table
        $query = "SELECT * FROM add_patient WHERE email='$email' AND password='$password'";
        $result = mysqli_query($conn, $query);
        $row = mysqli_fetch_assoc($result);

        if($row) {
            $_SESSION['user_name'] = $row['id']; // Assuming both admin and user are redirected to user dashboard for simplicity
            header('location: userdash.php');
            exit();
        } else {
            $errors[] = 'Incorrect email or password!';
        }
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <style type="text/css">
        * {
            margin: 0;
            padding: 0;
        }
        body {
            background-image: url("login.jpg");
            background-position: top;
            background-size: cover;
            font-family: Ubuntu Mono;
            margin-top: 40px;
        }
        .regform {
            width: 800px;
            background-color: rgb(0,0,6);
            margin: auto;
            color: #FFFFFF;
            padding: 10px 0px 10px 0px;
            text-align: center;
            border-radius: 15px 15px 0px 0px;
        }
        .main {
            background-color: rgba(0,0,0,0.5);
            width: 800px;
            margin: auto;
        }
        form {
            padding: 10px;
        }
        .name {
            margin-left: 25px;
            margin-top: 30px;
            width: 125px;
            color: white;
            font-size: 18px;
            font-weight: 700;
        }
        .email, .password {
            position: relative;
            left: 200px;
            top: -37px;
            line-height: 40px;
            width: 520px;
            border-radius: 6px;
            padding: 0 22px;
            font-size: 16px;
            color: #555;
        }
        .button {
            background-color: transparent;
            display: block;
            margin: 20px 0px 0px 20px;
            text-align: center;
            border-radius: 12px;
            padding: 14px 110px;
            outline: none;
            color: white;
            cursor: pointer;
            transition: 0.25s;
            width: 95%;
            font-size: larger;
            font-weight: bold;
        }
        .button:hover {
            background-color: #5390F5;
        }
        .log {
            color: whitesmoke;
            font-size: large;
        }
        .logi {
            color: rgb(255, 0, 0);
        }
        .logi:hover {
            color: purple;
        }
        .pat {
            color: whitesmoke;
            font-size: x-large;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="pat">
        <h1>Patient Record Keeping System</h1>
    </div>
    <div class="regform">
        <h1>Login</h1>
    </div>
    <div class="main">
        <form action="" method="POST">
            <?php
            if(!empty($errors)) {
                foreach($errors as $error) {
                    echo '<span class="error-msg">' . $error . '</span><br>';
                }
            }
            ?>
            <h2 class="name">Email</h2>
            <input class="email" type="email" name="email" required>

            <h2 class="name">Password</h2>
            <input class="password" type="password" required name="pwd">

            <input type="submit" name="submit" value="Login" class="button">
            <p class="log">Don't have an account? <a href="signup.php" class="logi">Sign Up</a></p>
        </form>
    </div>
</body>
</html>
