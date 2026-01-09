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
                        <h1 class="h3 mb-0 text-white"><i class="fas fa-fw fa-tachometer-alt"></i> Dashboard</h1>
                    </div>

                    <div class="row">
                        <div class="col-md-3">
                            <!-- Content Row -->
                            <div class="row">
                                <div class="col-md-12 mb-4">
                                    <div class="card border-left-primary shadow h-100 py-2">
                                        <div class="card-body">
                                            <div class="row no-gutters align-items-center">
                                                <div class="col mr-2">
                                                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Employee</div>
                                                    <div class="h5 mb-0 font-weight-bold text-primary">
                                                    <?php 
                                                        $total_emp = "SELECT * FROM employees";
                                                        $total_emp_query_run = mysqli_query($conn, $total_emp);

                                                        if($emp_total = mysqli_num_rows($total_emp_query_run))
                                                        {
                                                            echo $emp_total;
                                                        }else{
                                                            echo '0';
                                                        }
                                                    
                                                    ?>
                                                    </div>
                                                </div>
                                                <div class="col-auto">
                                                    <i class="fas fa-male fa-2x text-primary"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-12 mb-4">
                                    <div class="card border-left-success shadow h-100 py-2">
                                        <div class="card-body">
                                            <div class="row no-gutters align-items-center">
                                                <div class="col mr-2">
                                                    <div
                                                        class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                        Members</div>
                                                    <div class="h5 mb-0 font-weight-bold text-success">
                                                    <?php 
                                                        $total_mem = "SELECT * FROM members";
                                                        $total_mem_query_run = mysqli_query($conn, $total_mem);

                                                        if($mem_total = mysqli_num_rows($total_mem_query_run))
                                                        {
                                                            echo $mem_total;
                                                        }else{
                                                            echo '0';
                                                        }
                                                    
                                                    ?>
                                                    </div>
                                                </div>
                                                <div class="col-auto">
                                                    <i class="fas fa-users fa-2x text-success"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-12 mb-4">
                                    <div class="card border-left-info shadow h-100 py-2">
                                        <div class="card-body">
                                            <div class="row no-gutters align-items-center">
                                                <div class="col mr-2">
                                                    <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                                        Feedbacks</div>
                                                    <div class="h5 mb-0 font-weight-bold text-info">
                                                    <?php 
                                                        $total_fdback = "SELECT * FROM feedback";
                                                        $total_fdback_query_run = mysqli_query($conn, $total_fdback);

                                                        if($fdback_total = mysqli_num_rows($total_fdback_query_run))
                                                        {
                                                            echo $fdback_total;
                                                        }else{
                                                            echo '0';
                                                        }
                                                    
                                                    ?>
                                                    </div>
                                                </div>
                                                <div class="col-auto">
                                                    <i class="fas fa-clipboard-list fa-2x text-info"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-12 mb-4">
                                    <div class="card border-left-warning shadow h-100 py-2">
                                        <div class="card-body">
                                            <div class="row no-gutters align-items-center">
                                                <div class="col mr-2">
                                                    <div
                                                        class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                                        Pending Requests</div>
                                                    <div class="h5 mb-0 font-weight-bold text-warning">
                                                    <?php 
                                                        $total_pen = "SELECT * FROM members WHERE status = 'Pending'";
                                                        $total_pen_query_run = mysqli_query($conn, $total_pen);

                                                        if($pen_total = mysqli_num_rows($total_pen_query_run))
                                                        {
                                                            echo $pen_total;
                                                        }else{
                                                            echo '0';
                                                        }
                                                    
                                                    ?>
                                                    </div>
                                                </div>
                                                <div class="col-auto">
                                                    <i class="fas fa-paper-plane fa-2x text-warning"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-12 mb-4">
                                    <div class="card" style="height: 586px;">
                                        <div class="card-body">
                                            <h5 class="text-white fw-bold mb-5">Pakistan Populations</h5>
                                            <div class="progressbar" data-animate="false">
                                                    <?php 
                                                        $query = "SELECT COUNT(*) AS total_members FROM Members";
                                                        $result = $conn->query($query);

                                                        if ($result) {
                                                            $row = $result->fetch_assoc();
                                                            $totalMembers = $row['total_members'];
                                                    ?>
                                                        <div class="circle" data-percent="<?php echo $totalMembers;?>">
                                                    <?php
                                                        }else{
                                                    ?>
                                                            <div class="circle" data-percent="0">
                                                    <?php
                                                        }
                                                    ?>
                                                    <div></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="col-md-9">

                            <div class="row">
                                <div class="col-md-12">
                                    <!-- Province Population -->
                                    <div class="province_population mb-4">
                                        <div class="card border-left-primary">
                                            <div class="card-body">
                                                <h5 class="text-white fw-bold mb-5">Province Population</h5>

                                                <div class="row">
                                                    <div class="col-md-2">
                                                        <div class="card border-0">
                                                            <div class="card-body p-0">
                                                                <div class="province d-flex align-items-center">
                                                                    <div class="icon" style="background: #344cc0;">
                                                                        <i class="bi bi-graph-up-arrow"></i>
                                                                    </div>
                                                                    <div class="p_content">
                                                                        <h5 class="text-primary fw-bold">
                                                                            <small>Sindh</small><br />
                                                                            <?php 
                                                                                $total_sindh = "SELECT * FROM members WHERE state = 'sindh'";
                                                                                $total_sindh_query_run = mysqli_query($conn, $total_sindh);

                                                                                if($sindh_total = mysqli_num_rows($total_sindh_query_run))
                                                                                {
                                                                                    echo $sindh_total;
                                                                                }else{
                                                                                    echo '0';
                                                                                }
                                                                            
                                                                            ?>
                                                                        </h5>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-2">
                                                        <div class="card border-0">
                                                            <div class="card-body p-0">
                                                                <div class="province d-flex align-items-center">
                                                                    <div class="icon" style="background: #1cc88a;">
                                                                        <i class="bi bi-graph-up-arrow"></i>
                                                                    </div>
                                                                    <div class="p_content">
                                                                        <h5 class="text-success fw-bold">
                                                                            <small>Punjab</small><br />
                                                                            <?php 
                                                                                $total_punjab = "SELECT * FROM members WHERE state = 'Punjab'";
                                                                                $total_punjab_query_run = mysqli_query($conn, $total_punjab);

                                                                                if($punjab_total = mysqli_num_rows($total_punjab_query_run))
                                                                                {
                                                                                    echo $punjab_total;
                                                                                }else{
                                                                                    echo '0';
                                                                                }
                                                                            
                                                                            ?>
                                                                        </h5>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-2">
                                                        <div class="card border-0">
                                                            <div class="card-body p-0">
                                                                <div class="province d-flex align-items-center">
                                                                    <div class="icon" style="background: #ffb400;">
                                                                        <i class="bi bi-graph-up-arrow"></i>
                                                                    </div>
                                                                    <div class="p_content">
                                                                        <h5 class="text-warning fw-bold">
                                                                            <small>Balochistan</small><br />
                                                                            <?php 
                                                                                $total_balochistan = "SELECT * FROM members WHERE state = 'Balochistan'";
                                                                                $total_balochistan_query_run = mysqli_query($conn, $total_balochistan);

                                                                                if($balochistan_total = mysqli_num_rows($total_balochistan_query_run))
                                                                                {
                                                                                    echo $balochistan_total;
                                                                                }else{
                                                                                    echo '0';
                                                                                }
                                                                            
                                                                            ?>
                                                                        </h5>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-2">
                                                        <div class="card border-0">
                                                            <div class="card-body p-0">
                                                                <div class="province d-flex align-items-center">
                                                                    <div class="icon" style="background: #16b1ff;">
                                                                        <i class="bi bi-graph-up-arrow"></i>
                                                                    </div>
                                                                    <div class="p_content">
                                                                        <h5 class="text-info fw-bold"><small>KPK</small><br />
                                                                            <?php 
                                                                                $total_kpk = "SELECT * FROM members WHERE state = 'KPK'";
                                                                                $total_kpk_query_run = mysqli_query($conn, $total_kpk);

                                                                                if($kpk_total = mysqli_num_rows($total_kpk_query_run))
                                                                                {
                                                                                    echo $kpk_total;
                                                                                }else{
                                                                                    echo '0';
                                                                                }
                                                                            
                                                                            ?>
                                                                    </h5>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-2">
                                                        <div class="card border-0">
                                                            <div class="card-body p-0">
                                                                <div class="province d-flex align-items-center">
                                                                    <div class="icon" style="background: #d10b4f;">
                                                                        <i class="bi bi-graph-up-arrow"></i>
                                                                    </div>
                                                                    <div class="p_content">
                                                                        <h5 class="text-pink fw-bold">
                                                                            <small>Azad Kashmir</small><br />
                                                                            <?php 
                                                                                $total_azk = "SELECT * FROM members WHERE state = 'Azad Kashmir'";
                                                                                $total_azk_query_run = mysqli_query($conn, $total_azk);

                                                                                if($azk_total = mysqli_num_rows($total_azk_query_run))
                                                                                {
                                                                                    echo $azk_total;
                                                                                }else{
                                                                                    echo '0';
                                                                                }
                                                                            
                                                                            ?>
                                                                        </h5>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-2">
                                                        <div class="card border-0">
                                                            <div class="card-body p-0">
                                                                <div class="province d-flex align-items-center">
                                                                    <div class="icon" style="background: #e74a3b;">
                                                                        <i class="bi bi-graph-up-arrow"></i>
                                                                    </div>
                                                                    <div class="p_content">
                                                                        <h5 class="text-orange fw-bold">
                                                                            <small>Gilgit-Baltistan</small><br />
                                                                            <?php 
                                                                                $total_gb = "SELECT * FROM members WHERE state = 'Gilgit-Baltistan'";
                                                                                $total_gb_query_run = mysqli_query($conn, $total_gb);

                                                                                if($total_gb_total = mysqli_num_rows($total_gb_query_run))
                                                                                {
                                                                                    echo $total_gb_total;
                                                                                }else{
                                                                                    echo '0';
                                                                                }
                                                                            
                                                                            ?>
                                                                        </h5>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- End Province Population -->
                                </div>

                                <div class="col-md-4">
                                    <div class="row">
                                        <div class="col-md-12 mb-4">
                                            <div class="card">
                                                <div class="card-body">
                                                    <h5 class="text-white fw-bold mb-5">Eduction Status</h5>
                                                    <?php 
                                                        $total_lit = "SELECT * FROM members WHERE literacy_status = 'Literacy'";
                                                        $total_lit_query_run = mysqli_query($conn, $total_lit);

                                                        $total_lit_mem = "SELECT * FROM members";
                                                        $total_lit_mem_query_run = mysqli_query($conn, $total_lit_mem);

                                                        $total_Ilit = "SELECT * FROM members WHERE literacy_status = 'Illiteracy'";
                                                        $total_Ilit_query_run = mysqli_query($conn, $total_Ilit);

                                                        if($total_lit_total = mysqli_num_rows($total_lit_query_run) AND $total_lit_mem_total = mysqli_num_rows($total_lit_mem_query_run))
                                                        {
                                                           $total_literacy = ($total_lit_total / $total_lit_mem_total) * 100;
                                                        }

                                                        if($total_Ilit_total = mysqli_num_rows($total_Ilit_query_run) AND $total_lit_mem_total = mysqli_num_rows($total_lit_mem_query_run))
                                                        {
                                                           $total_Iliteracy = ($total_Ilit_total / $total_lit_mem_total) * 100;
                                                        }

                                                        
                                                    
                                                    ?>
                                                    <canvas id="education"></canvas>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-12">
                                            <div class="card mb-4" style="height: 410px;">
                                                <div class="card-body">
                                                    <h5 class="text-white fw-bold mb-5">Birth & Death Status</h5>
                                                    <div class="chart-pie pt-4">
                                                        <?php 
                                                            $members = "SELECT * FROM members";
                                                            $members_query = mysqli_query($conn, $members);

                                                            $alive = "SELECT * FROM members INNER JOIN death_info ON members.cnic != death_info.death_cnic WHERE members.user_id = death_info.user_id";
                                                            $alive_query = mysqli_query($conn, $alive);

                                                            $death = "SELECT * FROM members INNER JOIN death_info ON members.cnic = death_info.death_cnic WHERE members.user_id = death_info.user_id";
                                                            $death_query = mysqli_query($conn, $death);

                                                            if($total_alive = mysqli_num_rows($alive_query) AND $total_members = mysqli_num_rows($members_query))
                                                            {
                                                                $totalAlive = floor(($total_alive / $total_members) * 100);
                                                            }

                                                            if($total_death = mysqli_num_rows($death_query) AND $total_members = mysqli_num_rows($members_query))
                                                            {
                                                                $totalDeath = floor(($total_death / $total_members) * 100);
                                                            }

                                                        ?>
                                                        <canvas id="myPieChart"></canvas>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-8">
                                    <div class="row">
                                        <div class="col-md-12 mb-4">
                                            <div class="card">
                                                <div class="card-body">
                                                    <h5 class="text-white fw-bold mb-5">Marital Status</h5>
                                                    <?php 
                                                        $mem = "SELECT * FROM members";
                                                        $query_married_mem = mysqli_query($conn, $mem);

                                                        // Married 
                                                        $married_mem = "SELECT * FROM members WHERE marital_status = 'Married'";
                                                        $query_total_married = mysqli_query($conn, $married_mem);
                                                        if($total_married_mem = mysqli_num_rows($query_married_mem) AND $total_married = mysqli_num_rows($query_total_married))
                                                        {   
                                                           $total_married_member = floor(($total_married*100) / $total_married_mem);
                                                        }

                                                        // Single
                                                        $married_single = "SELECT * FROM members WHERE marital_status = 'single'";
                                                        $query_total_single = mysqli_query($conn, $married_single);
                                                        if($total_married_mem = mysqli_num_rows($query_married_mem) AND $total_single = mysqli_num_rows($query_total_single))
                                                        {   
                                                            $total_single_member = floor(($total_single*100) / $total_married_mem);
                                                        }

                                                        // Widowed
                                                        $married_widowed = "SELECT * FROM members WHERE marital_status = 'Widowed'";
                                                        $query_total_widowed = mysqli_query($conn, $married_widowed);
                                                        if($total_married_mem = mysqli_num_rows($query_married_mem) AND $total_widowed = mysqli_num_rows($query_total_widowed))
                                                        {   
                                                            $total_widowed_member = floor(($total_widowed*100) / $total_married_mem);
                                                        }

                                                        // Divorced
                                                        $married_divorced = "SELECT * FROM members WHERE marital_status = 'Divorced'";
                                                        $query_total_divorced = mysqli_query($conn, $married_divorced);
                                                        if($total_married_mem = mysqli_num_rows($query_married_mem) AND $total_divorced = mysqli_num_rows($query_total_divorced))
                                                        {   
                                                            $total_divorced_member = floor(($total_divorced*100) / $total_married_mem);
                                                        }
                                                    
                                                    ?>
                                                    <canvas id="life"></canvas>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-12 mb-4">
                                            <div class="card">
                                                <div class="card-header bg-dark">
                                                    <strong class="card-title text-white">Recent Feedback</strong>
                                                    <a class="float-right small text-white" href="feedback.php">View all</a>
                                                </div>
                                                <div class="card-body my-n2">
                                                    <table class="table table-striped table-hover table-borderless">
                                                        <thead>
                                                            <tr>
                                                                <th>User ID</th>
                                                                <th>Name</th>
                                                                <th>Feedback</th>
                                                                <th>Date</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                        <?php
                                                            $sql = "SELECT * FROM feedback INNER JOIN profiles ON feedback.user_id = profiles.user_id ORDER BY `feedback_id` DESC LIMIT 0,5";
                                                            $result = $conn->query($sql);
                                                            if ($result->num_rows > 0) {
                                                                $sr = 1; 
                                                                while ($row = $result->fetch_assoc()) {
                                                        ?>
                                                            <tr>
                                                                <td><?php echo $sr;?></td>
                                                                <td><?php echo $row['name_of_person'];?></td>
                                                                <td><?php echo $row['feedback_text'];?></td>
                                                                <td><?php echo $row['feedback_text'];?></td>
                                                                <td><?php echo $row['timestamp'];?></td>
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
    <script type="text/javascript">
        
        var educatedCount = <?php echo $total_literacy?>;
        var uneducatedCount = <?php echo $total_Iliteracy?>;
        var marriedMember = <?php echo $total_married_member?>;
        var singleMember = <?php echo $total_single_member?>;
        var widowedMember = <?php echo $total_widowed_member?>;
        var divorcedMember = <?php echo $total_divorced_member?>;
        var memberAlive = <?php echo $totalAlive?>;
        var memberDeath = <?php echo $totalDeath?>;

        new Chart(document.getElementById('education'), {
            type: 'doughnut',
            data: {
                labels: ['Educated', 'Un-Educated'],
                datasets: [{
                    data: [educatedCount, uneducatedCount],
                    backgroundColor: [
                        '#344cc0',
                        '#ffb400',
                    ],
                }]
            },
            options: {
                title: {
                    display: true,
                    text: "Pie chart for"
                },
                response: true
            }

        });

        new Chart(document.getElementById('life'), {
            type: 'bar',
            data: {
                labels: ['Never Married', 'Currently Married', 'Widowed', 'Divorced'],
                datasets: [{
                    data: [singleMember, marriedMember, widowedMember, divorcedMember],
                    borderWidth: 1,
                    backgroundColor: ['#1cc88a', '#344cc0', '#d10b4f', '#ffb400'],
                }]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });

        // Pie Chart Example
        var ctx = document.getElementById("myPieChart");
        var myPieChart = new Chart(ctx, {
            type: 'pie',
            data: {
                labels: ["Alive", "Death"],
                datasets: [{
                    data: [memberAlive, memberDeath],
                    backgroundColor: ['#344cc0', '#d10b4f'],
                    hoverBorderColor: "rgba(234, 236, 244, 1)",
                }],
            },
            options: {
                maintainAspectRatio: false,
                tooltips: {
                    backgroundColor: "rgb(255,255,255)",
                    bodyFontColor: "#858796",
                    borderColor: '#dddfeb',
                    borderWidth: 1,
                    xPadding: 15,
                    yPadding: 15,
                    displayColors: false,
                    caretPadding: 10,
                },
                legend: {
                    display: false
                },
                cutoutPercentage: 80,
            },
        });

        $(document).ready(function ($) {
            function animateElements() {
                $('.progressbar').each(function () {
                    var elementPos = $(this).offset().top;
                    var topOfWindow = $(window).scrollTop();
                    var percent = $(this).find('.circle').attr('data-percent');
                    var percentage = parseInt(percent, 10) / parseInt(100, 10);
                    var animate = $(this).data('animate');
                    if (elementPos < topOfWindow + $(window).height() - 30 && !animate) {
                        $(this).data('animate', true);
                        $(this).find('.circle').circleProgress({
                            startAngle: -Math.PI / 2,
                            value: percent / 100,
                            size: 300,
                            thickness: 80,
                            emptyFill: "#00000033",
                            fill: {
                                color: '#d10b4f'
                            }
                        }).on('circle-animation-progress', function (event, progress, stepValue) {
                            $(this).find('div').text((stepValue * 100).toFixed(1));
                        }).stop();
                    }
                });
            }

            // Show animated elements
            animateElements();
            $(window).scroll(animateElements);




        }); //end document ready function



    </script>

</body>

</html>