<?php 
    session_start();
    require_once('db_connect.php');
    $conn = connectToDatabase();

    if (isset($_POST['add'])) {
        $employeeName = mysqli_real_escape_string($conn, $_POST['employeeName']);
        $employeeEmail = mysqli_real_escape_string($conn, $_POST['employeeEmail']);
        $employeePassword = md5($_POST['employeePassword']);
        $employeeMobile = mysqli_real_escape_string($conn, $_POST['employeeMobile']);
        $selectState = mysqli_real_escape_string($conn, $_POST['selectState']);
        $selectCity = mysqli_real_escape_string($conn, $_POST['selectCity']);

        $insert = "INSERT INTO `users`(`user_name`, `user_email`, `user_password`, `user_type`) VALUES ('$employeeName','$employeeEmail','$employeePassword','Employee')";
        if ($conn->query($insert) === TRUE) {
            $unique_id = mysqli_insert_id($conn);
            $insertQuery = "INSERT INTO Employees (`user_id`, `employee_name`, `employee_email`, `employee_password`, `employee_mobile`, `state`, `city`) VALUES ('$unique_id', '$employeeName', '$employeeEmail', '$employeePassword', '$employeeMobile', '$selectState', '$selectCity')";
            if ($conn->query($insertQuery) === TRUE) {
                $_SESSION['success'] = "Employee Added Successfully!";
                header('location: ../all_employee.php');
            }
        } else {
            $_SESSION['error'] = "Employee Not Added";
            header('location: ../all_employee.php');
        }
    }
    

?>