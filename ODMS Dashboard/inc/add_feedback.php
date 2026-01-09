<?php 
    session_start();
    require_once('db_connect.php');
    $conn = connectToDatabase();

    if (isset($_POST['submit'])) {
        $user_id = mysqli_real_escape_string($conn, $_POST['user_id']);
        $feedBack = mysqli_real_escape_string($conn, $_POST['feedBack']);
        
        $insert = "INSERT INTO `feedback`(`user_id`, `feedback_text`) VALUES ('$user_id','$feedBack')";
        if ($conn->query($insert) === TRUE) {
            $_SESSION['success'] = "Feedback Added Successfully!";
            header('location: ../feedback.php');
        } else {
            $_SESSION['error'] = "Feedback Not Added";
            header('location: ../feedback.php');
        }
    }
    

?>