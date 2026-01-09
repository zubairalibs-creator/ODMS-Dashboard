<?php 
    require_once('inc/head.php');
    if($_SESSION['user_type'] != "User"){
        header('location:404.php');
    }
?>

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <?php require_once('inc/sidebar.php');?>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <?php require_once('inc/navbar.php');?>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-white"><i class="bi bi-person-fill-x"></i> Death Information</h1>
                    </div>

                    <div class="row">
                        <div class="col-md-12 mb-4">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="mb-3"><i class="bi bi-file-earmark-plus"></i> Add Death Information</h5>
                                    <hr/>
                                    <form action="inc/add_death.php" method="POST">
                                        <div class="row d-flex align-items-center">
                                            <div class="col-md-3">
                                                <div class="form-group m-0">
                                                    <label class="text-gray-300" for="feedBack">Name Of The Person</label>
                                                    <input type="hidden" class="form-control rounded-0" name="user_id" value="40" required="">
                                                    <input type="text" class="form-control rounded-0" name="name" placeholder="Enter Name" required="">
                                                </div>
                                            </div>

                                            <div class="col-md-3">
                                                <div class="form-group m-0">
                                                    <label class="text-gray-300" for="feedBack">CNIC</label>
                                                    <input type="text" class="form-control rounded-0" name="cnic" placeholder="Enter CNIC" required="">
                                                </div>
                                            </div>

                                            <div class="col-md-3">
                                                <div class="form-group m-0">
                                                    <label class="text-gray-300" for="feedBack">Age</label>
                                                    <input type="text" class="form-control rounded-0" name="age" placeholder="Enter Age" required="">
                                                </div>
                                            </div>

                                            <div class="col-md-3 pt-2">
                                                <label></label>
                                                <button type="submit" class="btn btn-primary w-100 py-3 rounded-0" name="submit"><i class="bi bi-plus"></i> Add Death Information</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <!-- DataTales Example -->
                            <div class="card shadow mb-4">
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table id="employee" class="table table-striped table-hover table-borderless" style="width:100%">
                                            <thead>
                                                <tr>
                                                    <th>Serial No</th>
                                                    <th>Name</th>
                                                    <th>CNIC</th>
                                                    <th>Age</th>
                                                    <th>Date & Time</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                    $sql = "SELECT * FROM death_info WHERE user_id = $user_id";
                                                    $result = $conn->query($sql);
                                                    if ($result->num_rows > 0) {
                                                        $sr = 1; 
                                                        while ($row = $result->fetch_assoc()) {
                                                ?>
                                                <tr>
                                                    <td><?php echo $sr;?></td>
                                                    <td><?php echo $row['death_name'];?></td>
                                                    <td><?php echo $row['death_cnic'];?></td>
                                                    <td><?php echo $row['death_age'];?></td>
                                                    <td><?php echo $row['timestamp'];?></td>
                                                    <td><a class="text-danger" href="inc/delete.php?death_id=<?php echo $row['death_id'];?>"><i class="bi bi-trash"></i></a></td>
                                                </tr>
                                                <?php } }?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    
                </div>
                <!-- /.container-fluid -->
            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
            <?php require_once('inc/footer.php');?>
            <!-- End of Footer -->

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    

    <?php require_once('inc/script.php');?>
    <script>
        new DataTable('#employee');
    </script>

</body>

</html>