<?php require_once('inc/head.php');?>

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
                        <h1 class="h3 mb-0 text-white"><i class="fas fa-users"></i> All Members</h1>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <!-- DataTales Example -->
                            <div class="card shadow mb-4">
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <?php  if($user_type == "User"){ ?>
                                        <table id="employee" class="table table-striped table-hover table-borderless" style="width:100%">
                                            <thead>
                                                <tr>
                                                    <th>Serial No</th>
                                                    <th>Name</th>
                                                    <th>Relationship</th>
                                                    <th>Marital Status</th>
                                                    <th>Gender</th>
                                                    <th>Contact</th>
                                                    <th>city</th>
                                                    <th>State</th>
                                                    <th>Status</th>
                                                    <?php 
                                                        if($user_type === "User"){
                                                    ?>
                                                        <th>Action</th>
                                                    <?php }?>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                    $sql = "SELECT * FROM members WHERE user_id = $user_id";
                                                
                                                    $result = $conn->query($sql);
                                                    if ($result->num_rows > 0) {
                                                        $sr = 1; 
                                                        while ($row = $result->fetch_assoc()) {
                                                ?>
                                                            <tr>
                                                                <td class="text-capitalize"><?php echo $sr;?></td>
                                                                <td class="text-capitalize"><?php echo $row["name_of_person"];?></td>
                                                                <td class="text-capitalize"><?php echo $row["relationship_to_head"];?></td>
                                                                <td class="text-capitalize"><?php echo $row["marital_status"];?></td>
                                                                <td class="text-capitalize"><?php echo $row["gender"];?></td>
                                                                <td><?php echo $row["contact"];?></td>
                                                                <td class="text-capitalize"><?php echo $row["village_town"];?></td>
                                                                <td class="text-capitalize"><?php echo $row["state"];?></td>
                                                                <td class="<?php 
                                                                    if($row["status"] == 'Approve'){
                                                                        echo "text-success";
                                                                    }elseif($row["status"] == 'Rejected'){
                                                                        echo "text-danger";
                                                                    }else{
                                                                        echo "text-warning";
                                                                    }?>">
                                                                    <?php echo $row["status"];?></td>

                                                                <?php 
                                                                    if($user_type === "User"){
                                                                ?>
                                                                <td>
                                                                    <a class="text-success pr-3" href="view_member.php?mem_id=<?php echo $row["member_id"];?>"><i class="bi bi-eye"></i></a>
                                                                    <a class="text-warning pr-3" href="edit_member.php?mem_id=<?php echo $row["member_id"];?>"><i class="bi bi-pencil-square"></i></a>
                                                                    <a class="text-danger pr-3" href="inc/delete.php?mem_id=<?php echo $row["member_id"];?>"><i class="bi bi-trash"></i></a>
                                                                </td>
                                                                <?php }?>
                                                            </tr>
                                                <?php 
                                                            $sr++;
                                                        }
                                                    }
                                                ?>
                                            </tbody>
                                        </table>
                                        <?php }?>




                                        <?php  if($user_type !== "User"){ ?>
                                        <table id="employee" class="table table-striped table-hover table-borderless" style="width:100%">
                                            <thead>
                                                <tr>
                                                    <th>Serial No</th>
                                                    <th>Name</th>
                                                    <th>Relationship</th>
                                                    <th>Marital Status</th>
                                                    <th>Gender</th>
                                                    <th>Contact</th>
                                                    <th>city</th>
                                                    <th>State</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                    $sql = "SELECT * FROM users INNER JOIN profiles ON users.user_id = profiles.user_id";
                                                
                                                    $result = $conn->query($sql);
                                                    if ($result->num_rows > 0) {
                                                        $sr = 1; 
                                                        while ($row = $result->fetch_assoc()) {
                                                ?>
                                                            <tr>
                                                                <td class="text-capitalize"><?php echo $sr;?></td>
                                                                <td class="text-capitalize"><?php echo $row["name_of_person"];?></td>
                                                                <td class="text-capitalize"><?php echo $row["relationship_to_head"];?></td>
                                                                <td class="text-capitalize"><?php echo $row["marital_status"];?></td>
                                                                <td class="text-capitalize"><?php echo $row["gender"];?></td>
                                                                <td class="text-capitalize"><?php echo $row["contact"];?></td>
                                                                <td class="text-capitalize"><?php echo $row["village_town"];?></td>
                                                                <td class="text-capitalize"><?php echo $row["state"];?></td>
                                                                <td>
                                                                    <a class="text-success pr-3" href="view_family.php?user_id=<?php echo $row["user_id"];?>"><i class="bi bi-eye"></i></a>
                                                                </td>
                                                            </tr>
                                                <?php 
                                                            $sr++;
                                                        }
                                                    }
                                                ?>
                                            </tbody>
                                        </table>
                                        <?php }?>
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