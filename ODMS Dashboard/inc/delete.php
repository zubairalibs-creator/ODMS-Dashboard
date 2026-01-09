<?php 
    session_start();
    require_once('db_connect.php');
    $conn = connectToDatabase();

    if(isset($_GET['mem_id'])){
        $mem_id = $_GET['mem_id'];
        $sql = "DELETE FROM members WHERE member_id = {$mem_id}";
        if(mysqli_query($conn, $sql)){
            $_SESSION['success'] = "Member Deleted Successfully!";
            header('location:../all_member.php');
        }else{
            $_SESSION['error'] = "Member Not Deleted!";
            header('location:../all_member.php');
        }
    }else if(isset($_GET['emp_id'])){
        $emp_id = $_GET['emp_id'];
        $user_emp_id = $_GET['user_emp_id'];
        $sql = "DELETE FROM employees WHERE employee_id = {$emp_id}";
        if(mysqli_query($conn, $sql)){
            $sql = "DELETE FROM users WHERE user_id = {$user_emp_id}";
            if(mysqli_query($conn, $sql)){
                $_SESSION['success'] = "Employee Deleted Successfully!";
                header('location:../all_employee.php');
            }else{
                $_SESSION['error'] = "Employee Not Deleted!";
                header('location:../all_employee.php');
            }
        }
    }else if(isset($_GET['death_id'])){
        $death_id = $_GET['death_id'];
        $sql = "DELETE FROM `death_info` WHERE death_id = {$death_id}";
        if(mysqli_query($conn, $sql)){
            $_SESSION['success'] = "Deleted Successfully!";
            header('location:../death_information.php');
        }else{
            $_SESSION['error'] = "Not Deleted!";
            header('location:../death_information.php');
        }
    }else if(isset($_GET['feedback_id'])){
        $feedback_id = $_GET['feedback_id'];
        $sql = "DELETE FROM `feedback` WHERE 	feedback_id = {$feedback_id}";
        if(mysqli_query($conn, $sql)){
            $_SESSION['success'] = "Deleted Successfully!";
            header('location:../feedback.php');
        }else{
            $_SESSION['error'] = "Not Deleted!";
            header('location:../feedback.php');
        }
    }else {
        header('location:../404.php');
    }
?>


