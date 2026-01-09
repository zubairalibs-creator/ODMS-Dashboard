<?php
    session_start();
    require_once('db_connect.php');
    $conn = connectToDatabase();

    if (isset($_POST['login'])) {
        $email = mysqli_real_escape_string($conn, $_POST['email']);
        $password = md5($_POST['password']);

        $query = "SELECT * FROM users WHERE user_email='$email' AND user_password='$password'";
        $result = $conn->query($query);

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $_SESSION['user_id'] = $row['user_id'];
            $_SESSION['user_type'] = $row['user_type'];

            if($_SESSION['user_type'] == "Admin"){
                header('location: ../index.php');
            }else if($_SESSION['user_type']  == "Employee"){
                header('location: ../all_member.php');
            }else if($_SESSION['user_type']  == "User"){
                header('location: ../all_member.php');
            }else {
                header('location: ../login.php');
                $_SESSION['error'] = "Login failed. Check your email and password.";
            }
        } else {
            header('location: ../login.php');
            $_SESSION['error'] = "Login failed. Check your email and password.";
        }
    }
?>