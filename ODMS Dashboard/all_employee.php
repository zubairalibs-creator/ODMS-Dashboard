<?php 
    require_once('inc/head.php');
    if($_SESSION['user_type'] !== "Admin"){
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
                        <h1 class="h3 mb-0 text-white"><i class="bi bi-people-fill"></i> Employees</h1>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="mb-3">Add Employee Information</h5>
                                    <hr/>
                                    <form action="inc/add_employee.php" method="POST">
                                        <div class="form-group mb-3">
                                            <label class="text-gray-300" for="employeeName">Employee Name</label>
                                            <input type="text" class="form-control rounded-0" name="employeeName" placeholder="Enter name" required>
                                        </div>
                                        <div class="form-group mb-3">
                                            <label class="text-gray-300" for="employeeEmail">Employee E-mail ID</label>
                                            <input type="email" class="form-control rounded-0" name="employeeEmail" placeholder="Enter email" required>
                                        </div>
                                        <div class="form-group mb-3">
                                            <label class="text-gray-300" for="employeePassword">Employee Password</label>
                                            <input type="password" class="form-control rounded-0" name="employeePassword" placeholder="Enter Password" required>
                                        </div>
                                        <div class="form-group mb-3">
                                            <label class="text-gray-300" for="employeeMobile">Employee Mobile Number</label>
                                            <input type="tel" class="form-control rounded-0" name="employeeMobile" placeholder="Enter mobile number" required>
                                        </div>
                                        <div class="form-group mb-3">
                                            <label class="text-gray-300" for="selectState">Select State</label>
                                            <select class="form-control rounded-0" name="selectState" required>
                                                <option value="">Select a state</option>
                                                <option value="punjab">Punjab</option>
                                                <option value="sindh">Sindh</option>
                                                <option value="khyberpakhtunkhwa">Khyber Pakhtunkhwa</option>
                                                <option value="balochistan">Balochistan</option>
                                                <option value="gilgitbaltistan">Gilgit-Baltistan</option>
                                                <option value="azadkashmir">Azad Kashmir</option>
                                            </select>
                                        </div>
                                        <div class="form-group mb-3">
                                            <label class="text-gray-300" for="selectCity">Select City</label>
                                            <select class="form-control rounded-0" name="selectCity" required>
                                                <option value="">Select a city</option>
                                                <option value="lahore">Lahore</option>
                                                <option value="karachi">Karachi</option>
                                                <option value="islamabad">Islamabad</option>
                                                <option value="rawalpindi">Rawalpindi</option>
                                                <option value="peshawar">Peshawar</option>
                                                <option value="quetta">Quetta</option>
                                                <option value="faisalabad">Faisalabad</option>
                                                <option value="multan">Multan</option>
                                                <option value="sialkot">Sialkot</option>
                                                <option value="gujranwala">Gujranwala</option>
                                                <option value="jhelum">Jhelum</option>
                                                <option value="sargodha">Sargodha</option>
                                                <option value="murree">Murree</option>
                                                <option value="abbottabad">Abbottabad</option>
                                                <option value="mardan">Mardan</option>
                                                <option value="sukkur">Sukkur</option>
                                                <option value="hyderabad">Hyderabad</option>
                                                <option value="quaidabad">Quaidabad</option>
                                                <option value="swat">Swat</option>
                                                <option value="gilgit">Gilgit</option>
                                                <option value="skardu">Skardu</option>
                                                <option value="peshawar">Peshawar</option>
                                            </select>
                                        </div>
                                        <button type="submit" class="btn btn-primary w-100 py-3 rounded-0" name="add"><i class="bi bi-plus"></i> Add Employee</button>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-8">
                            <!-- DataTales Example -->
                            <div class="card shadow mb-4">
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table id="employee" class="table table-striped table-hover table-borderless" style="width:100%">
                                            <thead>
                                                <tr>
                                                    <th>Sr#</th>
                                                    <th>Name</th>
                                                    <th>Email</th>
                                                    <th>Contact</th>
                                                    <th>city</th>
                                                    <th>State</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                            <?php
                                                $sql = "SELECT * FROM employees";
                                                $result = $conn->query($sql);
                                                if ($result->num_rows > 0) {
                                                    $sr = 1; 
                                                    while ($row = $result->fetch_assoc()) {
                                            ?>
                                                        <tr>
                                                            <td class="text-capitalize"><?php echo $sr;?></td>
                                                            <td class="text-capitalize"><?php echo $row["employee_name"];?></td>
                                                            <td class="text-capitalize"><?php echo $row["employee_email"];?></td>
                                                            <td class="text-capitalize"><?php echo $row["employee_mobile"];?></td>
                                                            <td class="text-capitalize"><?php echo $row["city"];?></td>
                                                            <td class="text-capitalize"><?php echo $row["state"];?></td>
                                                            <td class="text-capitalize"><a class="text-danger text-center" href="inc/delete.php?emp_id=<?php echo $row["employee_id"];?>&&user_emp_id=<?php echo $row["user_id"];?>"><i class="bi bi-trash"></i></a></td>
                                                        </tr>
                                            <?php 
                                                        $sr++;
                                                    }
                                                    $conn->close();

                                                }
                                            ?>
                                           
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