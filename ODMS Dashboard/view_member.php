<?php require_once('inc/head.php');?>
<?php 
    $member_id = $_GET['mem_id'];
    @$userId = $_GET['user_id'];
    if($userId != NULL){
        $member = "SELECT * FROM `members` WHERE member_id = '$member_id' AND user_id = '$userId'"; 
    }else {
        $member = "SELECT * FROM `members` WHERE member_id = '$member_id'"; 
    }
    $query = mysqli_query($conn, $member);
    if(mysqli_num_rows($query) > 0){
        $row = mysqli_fetch_assoc($query);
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
                        <h1 class="h3 mb-0 text-white"><i class="fas fa-users"></i> View Member Details</h1>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <!-- DataTales Example -->
                            <div class="card shadow mb-4">
                                <div class="card-body">
                                    <table class="table table-striped table-hover table-bordered">
                                        <tr>
                                            <th class="text-capitalize">Name of The Person</th>
                                            <td class="text-capitalize"><?php echo $row['name_of_person'];?></td>
                                            <th class="text-capitalize">Relationship To Head</th>
                                            <td class="text-capitalize"><?php echo $row['relationship_to_head'];?></td>
                                        </tr>
                                        
                                        <tr>
                                            <th class="text-capitalize">Gender</th>
                                            <td class="text-capitalize"><?php echo $row['gender'];?></td>
                                            <th class="text-capitalize">Date Of Birth</th>
                                            <td class="text-capitalize"><?php echo $row['date_of_birth'];?></td>
                                        </tr>
                                        
                                        <tr>
                                            <th class="text-capitalize">Age (In Completed Years)</th>
                                            <td class="text-capitalize"><?php echo $row['age'];?></td>
                                            <th class="text-capitalize">CNIC</th>
                                            <td class="text-capitalize"><?php echo $row['cnic'];?></td>
                                        </tr>
                                        
                                        <tr>
                                            <th class="text-capitalize">Current Marital </th>
                                            <td class="text-capitalize"><?php echo $row['marital_status'];?></td>
                                            <th class="text-capitalize">Contact Number</th>
                                            <td class="text-capitalize"><?php echo $row['contact'];?></td>
                                        </tr>
                                        
                                        <tr> 
                                            <th class="text-capitalize">Religions</th>
                                            <td class="text-capitalize"><?php echo $row['religion'];?></td>
                                            <th class="text-capitalize">Disability</th>
                                            <td class="text-capitalize"><?php echo $row['disability'];?></td>
                                        </tr>
                                        
                                        <tr>    
                                            <th class="text-capitalize">Scheduled Caste/Scheduled Tribe</th>
                                            <td class="text-capitalize"><?php echo $row['sc_st_status'];?></td>
                                            <th class="text-capitalize">Mother Tongue</th>
                                            <td class="text-capitalize"><?php echo $row['mother_tongue'];?></td>
                                        </tr>
                                        
                                        <tr> 
                                            <th class="text-capitalize">Literacy / Illiteracy</th>
                                            <td class="text-capitalize"><?php echo $row['literacy_status'];?></td>
                                            <th class="text-capitalize">Work (any time during last year)</th>
                                            <td class="text-capitalize"><?php echo $row['work_last_year'];?></td>
                                        </tr>
                                        
                                        <tr>    
                                            <th class="text-capitalize">Occupation</th>
                                            <td class="text-capitalize"><?php echo $row['occupation'];?></td>
                                            <th class="text-capitalize">Nature of Industry Trade or Services</th>
                                            <td class="text-capitalize"><?php echo $row['industry_trade_services'];?></td>
                                        </tr>
                                        
                                        <tr>    
                                            <th class="text-capitalize">Class of Work</th>
                                            <td class="text-capitalize"><?php echo $row['class_of_work'];?></td>
                                            <th class="text-capitalize">Qualification Type</th>
                                            <td class="text-capitalize"><?php echo $row['qualification_type'];?></td>
                                        </tr>
                                        
                                        <tr>    
                                            <th class="text-capitalize">Country Name</th>
                                            <td class="text-capitalize"><?php echo $row['country_name'];?></td>
                                            <th class="text-capitalize">State</th>
                                            <td class="text-capitalize"><?php echo $row['state'];?></td>
                                        </tr>
                                        
                                        <tr>    
                                            <th class="text-capitalize">District</th>
                                            <td class="text-capitalize"><?php echo $row['district'];?></td>
                                            <th class="text-capitalize">Village/Town</th>
                                            <td class="text-capitalize"><?php echo $row['village_town'];?></td>
                                        </tr>
                                        
                                        <tr>
                                            <th class="text-capitalize">Status</th>
                                            <td class="text-capitalize"><?php echo $row['status'];?></td>
                                        </tr>
                                        <?php echo ($row['reason'] != NULL) ? "<tr><td colspan='4' class='text-danger'>" . $row['reason'] . "</td></tr>" : ""; ?>

                                        
                                    </table>
                                </div>
                            </div>

                            <?php if($user_type === "Employee") {?>
                            <div class="card">
                                <div class="card-body">
                                        <h5 class="mb-3"><i class="bi bi-file-earmark-plus"></i> Change Member Status</h5>
                                        <hr>
                                        <form action="inc/updateStatus.php" method="POST">
                                            <input type="hidden" class="form-control rounded-0" value="<?php echo $row['member_id']?>" name="member_id" required="">
                                            <input type="hidden" class="form-control rounded-0" value="<?php echo $userId;?>" name="user_id" required="">
                                            <div class="row d-flex align-items-center">
                                                <div class="col-md-3">
                                                    <label class="text-gray-300 text-capitalize" for="feedBack">Status</label>
                                                    <select name="status" class="form-control rounded-0">
                                                        <option value="Pending">Pending</option>
                                                        <option value="Approve">Approve</option>
                                                        <option value="Rejected">Rejected</option>
                                                    </select>
                                                </div>

                                                <div class="col-md-6">
                                                    <div class="form-group m-0">
                                                        <label class="text-gray-300 text-capitalize" for="feedBack">If the member is rejected, please provide the reason</label>
                                                        <input type="text" class="form-control rounded-0" name="reason" placeholder="Enter Reason">
                                                    </div>
                                                </div>

                                                <div class="col-md-3 pt-2">
                                                    <label></label>
                                                    <button type="submit" class="btn btn-primary w-100 py-3 rounded-0" name="submit"><i class="bi bi-plus"></i> Change Status</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <?php } ?>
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