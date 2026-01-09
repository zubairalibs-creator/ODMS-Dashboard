<?php 
    session_start();
    require_once('inc/db_connect.php');
    $conn = connectToDatabase();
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
    
    <div class="container">
        <div class="row d-flex justify-content-center align-items-center" style="height:100vh">
            <div class="col-md-6">
                <?php 
                    if(isset($_SESSION['success'])){
                        $success = $_SESSION['success'];
                ?>
                    <h5 class="text-success text-center"><?php echo $success ;?></h5>
                <?php
                        unset($_SESSION['success']);
                    }elseif(isset($_SESSION['error'])){
                        $error = $_SESSION['error'];
                ?>
                    <h5 class="text-danger text-center"><?php echo $error ;?></h5>
                <?php
                        unset($_SESSION['error']);
                    }
                ?>
                <div class="card">
                    <div class="card-body">
                        <h2 class="text-center">Login</h2><hr/>
                        <form action="inc/login.php" method="POST">
                            <div class="form-group">
                                <label for="email">E-mail ID</label>
                                <input type="email" class="form-control rounded-0" name="email" placeholder="Enter E-mail ID" required>
                            </div>
                            <div class="form-group">
                                <label for="password">Password</label>
                                <input type="password" class="form-control rounded-0" name="password" placeholder="Enter Password" required>
                            </div>
                            <button type="submit" class="btn btn-primary rounded-0 py-3 w-100" name="login">Login</button>

                            <p class="text-center mt-3">Don't have an account ? <a href="create_account.php"> Create a Account</a></p>
                        </form>
                    </div>
                </div>
            </div>
       </div> 
    </div>
    <?php require_once('inc/script.php');?>
</body>

</html>