<?php 
    session_start();
    require_once('inc/db_connect.php');
    $conn = connectToDatabase();

    if(!isset($_SESSION['user_id'])){
        header('location:login.php');
    }
    
	$user_id = $_SESSION['user_id'];
	$selectUser = "SELECT * FROM `users` WHERE user_id = $user_id";
	$query = mysqli_query($conn, $selectUser);
	if(mysqli_num_rows($query) > 0){
		$user_row = mysqli_fetch_assoc($query);
		$username = $user_row['user_name'];
		$user_type = $user_row['user_type'];
	}

?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Online Demography Management System</title>

    <!-- Custom fonts for this template-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet" type="text/css"/>
    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">

</head>

<body id="page-top">