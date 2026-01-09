<?php 
    session_start();
    require_once('db_connect.php');
    $conn = connectToDatabase();

    if (isset($_POST['create'])) {
        $name = mysqli_real_escape_string($conn, $_POST['name']);
        $email = mysqli_real_escape_string($conn, $_POST['email']);
        $password = md5($_POST['password']);
    
        $checkQuery = "SELECT * FROM users WHERE user_email='$email'";
        $checkResult = $conn->query($checkQuery);
    
        if ($checkResult->num_rows > 0) {
            header('location: ../create_account.php');
            $_SESSION['error'] = "This Email Already Exists";
        } else {
            $insert = "INSERT INTO `users`(`user_name`, `user_email`, `user_password`, `user_type`) VALUES ('$name','$email','$password','User')";
            
            if ($conn->query($insert) === TRUE) {
                $unique_id = mysqli_insert_id($conn);
                $insertUser = "INSERT INTO `profiles`(`user_id`) VALUES ('$unique_id')";
                if ($conn->query($insertUser) === TRUE) {
                    $_SESSION['success'] = "Account Created Successfully";
                    header('location: ../login.php');
                }else {
                    $_SESSION['error'] = "OOPS! Account Not Created";
                    header('location: ../create_account.php');
                }
            } else {
                $_SESSION['error'] = "OOPS! Account Not Created";
                header('location: ../create_account.php');
            }
        }
    
        $conn->close();
    }
    

?>