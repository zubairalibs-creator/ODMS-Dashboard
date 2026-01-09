<?php 
    session_start();
    require_once('db_connect.php');
    $conn = connectToDatabase();

    if (isset($_POST['submit'])) {
        $user_id = mysqli_real_escape_string($conn, $_POST['user_id']);
        $name = mysqli_real_escape_string($conn, $_POST['name']);
        $cnic = mysqli_real_escape_string($conn, $_POST['cnic']);
        $age = mysqli_real_escape_string($conn, $_POST['age']);
        
        $insert = "INSERT INTO `death_info`(`user_id`, `death_name`, `death_cnic`, `death_age`) VALUES ('$user_id','$name','$cnic','$age')";
        if ($conn->query($insert) === TRUE) {
            $_SESSION['success'] = "Death Information Added Successfully!";
            header('location: ../death_information.php');
        } else {
            $_SESSION['error'] = "Death Information Not Added";
            header('location: ../death_information.php');
        }
    }
    

?>