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
                        <h1 class="h3 mb-0 text-white"><i class="bi bi-person-fill-add"></i> Profile</h1>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <!-- DataTales Example -->
                            <div class="card shadow mb-4">
                                <div class="card-body">
                                    <?php 
                                        $profile = "SELECT * FROM `profiles` INNER JOIN `users` ON profiles.user_id = users.user_id WHERE profiles.user_id = '$user_id'"; 
                                        $query = mysqli_query($conn, $profile);
                                        if(mysqli_num_rows($query) > 0){
                                            $user_row = mysqli_fetch_assoc($query);
                                        }
                                    ?>
                                    <form action="inc/profile.php" method="POST">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group mb-3">
                                                    <label class="text-gray-300" for="personName">Name of The Person</label>
                                                    <input type="hidden" class="form-control rounded-0" name="profile_id" value="<?php echo $user_row['profile_id'];?>" required>
                                                    <input type="hidden" class="form-control rounded-0" name="user_id" value="<?php echo $user_row['user_id'];?>" required>
                                                    <input type="text" class="form-control rounded-0" name="personName" value="<?php echo $user_row['name_of_person'];?>" required>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group mb-3">
                                                    <label class="text-gray-300" for="relationshipToHead">Relationship To Head</label>
                                                    <input type="text" class="form-control rounded-0" value="<?php echo $user_row['relationship_to_head'];?>" name="relationshipToHead" required>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group mb-3">
                                                    <label class="text-gray-300" for="gender">Gender</label>
                                                    <select class="form-control rounded-0" name="gender" required>
                                                        <option value="male" <?php if($user_row['gender'] == "male"){ echo "selected"; }else {echo "";}?>>Male</option>
                                                        <option value="female" <?php if($user_row['gender'] == "female"){ echo "selected"; }else {echo "";}?>>Female</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group mb-3">
                                                    <label class="text-gray-300" for="dateOfBirth">Date Of Birth</label>
                                                    <input type="date" class="form-control rounded-0" value="<?php echo $user_row['date_of_birth'];?>" name="dateOfBirth" required>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group mb-3">
                                                    <label class="text-gray-300" for="age">Age (In Completed Years)</label>
                                                    <input type="number" class="form-control rounded-0" value="<?php echo $user_row['age'];?>" name="age" required>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group mb-3">
                                                    <label class="text-gray-300" for="cnic">CNIC</label>
                                                    <input type="text" class="form-control rounded-0" value="<?php echo $user_row['cnic'];?>" name="cnic" required>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group mb-3">
                                                    <label class="text-gray-300" for="maritalStatus">Current Marital Status</label>
                                                    <select class="form-control rounded-0" name="maritalStatus" required>
                                                        <option value="single" <?php if($user_row['marital_status'] == "single"){ echo "selected"; }else {echo "";}?>>Single</option>
                                                        <option value="married" <?php if($user_row['marital_status'] == "married"){ echo "selected"; }else {echo "";}?>>Married</option>
                                                        <option value="divorced" <?php if($user_row['marital_status'] == "divorced"){ echo "selected"; }else {echo "";}?>>Divorced</option>
                                                        <option value="widowed" <?php if($user_row['marital_status'] == "widowed"){ echo "selected"; }else {echo "";}?>>Widowed</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group mb-3">
                                                    <label class="text-gray-300" for="contact">Contact Number</label>
                                                    <input type="text" class="form-control rounded-0" value="<?php echo $user_row['contact'];?>" name="contact" required>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group mb-3">
                                                    <label class="text-gray-300" for="religions">Religions</label>
                                                    <input type="text" class="form-control rounded-0" value="<?php echo $user_row['religion'];?>" name="religions" required>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group mb-3">
                                                    <label class="text-gray-300" for="disability">Disability (Yes/No)</label>
                                                    <select class="form-control rounded-0" name="disability" required>
                                                        <option value="yes" <?php if($user_row['disability'] == "yes"){ echo "selected"; }else {echo "";}?>>Yes</option>
                                                        <option value="no" <?php if($user_row['disability'] == "no"){ echo "selected"; }else {echo "";}?>>No</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group mb-3">
                                                    <label class="text-gray-300" for="casteTribe">Scheduled Caste (SC)/Scheduled Tribe (ST) (Yes/No)</label>
                                                    <select class="form-control rounded-0" name="casteTribe" required>
                                                        <option value="yes" <?php if($user_row['sc_st_status'] == "yes"){ echo "selected"; }else {echo "";}?>>Yes</option>
                                                        <option value="no" <?php if($user_row['sc_st_status'] == "no"){ echo "selected"; }else {echo "";}?>>No</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group mb-3">
                                                    <label class="text-gray-300" for="motherTongue">Mother Tongue</label>
                                                    <input type="text" class="form-control rounded-0" value="<?php echo $user_row['mother_tongue'];?>" name="motherTongue" required>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group mb-3">
                                                    <label class="text-gray-300" for="literacyStatus">Literacy Status (Literacy / Illiteracy)</label>
                                                    <select class="form-control rounded-0" name="literacyStatus" required>
                                                        <option value="literacy" <?php if($user_row['literacy_status'] == "literacy"){ echo "selected"; }else {echo "";}?>>Literacy</option>
                                                        <option value="illiteracy" <?php if($user_row['literacy_status'] == "illiteracy"){ echo "selected"; }else {echo "";}?>>Illiteracy</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group mb-3">
                                                    <label class="text-gray-300" for="workLastYear">Work (any time during last year)</label>
                                                    <select class="form-control rounded-0" name="workLastYear" required>
                                                        <option value="Worked More Than 6 Months"  <?php if($user_row['work_last_year'] == "Worked More Than 6 Months"){ echo "selected"; }else {echo "";}?>>Worked More Than 6 Months</option>
                                                        <option value="Worked Less Than 6 Months"  <?php if($user_row['work_last_year'] == "Worked Less Than 6 Months"){ echo "selected"; }else {echo "";}?>>Worked Less Than 6 Months</option>
                                                        <option value="Non Worker" <?php if($user_row['work_last_year'] == "Non Worker"){ echo "selected"; }else {echo "";}?>>Non Worker</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group mb-3">
                                                    <label class="text-gray-300" for="occupation">Occupation</label>
                                                    <input type="text" class="form-control rounded-0" value="<?php echo $user_row['occupation'];?>" name="occupation" required>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group mb-3">
                                                    <label class="text-gray-300" for="industryTradeServices">Nature of Industry Trade or Services</label>
                                                    <input type="text" class="form-control rounded-0" value="<?php echo $user_row['industry_trade_services'];?>" name="industryTradeServices" required>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group mb-3">
                                                    <label class="text-gray-300" for="classOfWork">Class of Work</label>
                                                    <input type="text" class="form-control rounded-0" value="<?php echo $user_row['class_of_work'];?>" name="classOfWork" required>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group mb-3">
                                                    <label class="text-gray-300" for="qualificationType">Qualification Type</label>
                                                    <select class="form-control rounded-0" name="qualificationType" required>
                                                        <option value="SSC" <?php if($user_row['qualification_type'] == "SSC"){ echo "selected"; }else {echo "";}?>>SSC</option>
                                                        <option value="HSC" <?php if($user_row['qualification_type'] == "HSC"){ echo "selected"; }else {echo "";}?>>HSC</option>
                                                        <option value="Graduate" <?php if($user_row['qualification_type'] == "Graduate"){ echo "selected"; }else {echo "";}?>>Graduate</option>
                                                        <option value="PostGraduate" <?php if($user_row['qualification_type'] == "PostGraduate"){ echo "selected"; }else {echo "";}?>>Post Graduate</option>
                                                        <option value="PhD" <?php if($user_row['qualification_type'] == "PhD"){ echo "selected"; }else {echo "";}?>>PhD</option>
                                                        <option value="LowestQualification" <?php if($user_row['qualification_type'] == "LowestQualification"){ echo "selected"; }else {echo "";}?>>Lowest Qualification</option>
                                                        <option value="HighestQualification" <?php if($user_row['qualification_type'] == "HighestQualification"){ echo "selected"; }else {echo "";}?>>Highest Qualification</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group mb-3">
                                                    <label class="text-gray-300" for="countryName">Country Name</label>
                                                    <input type="text" class="form-control rounded-0" value="<?php echo $user_row['country_name'];?>" name="countryName" required>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group mb-3">
                                                    <label class="text-gray-300" for="state">State</label>
                                                    <select class="form-control rounded-0" name="state" required>
                                                        <option value="">Select a state</option>
                                                        <option value="punjab" <?php if($user_row['state'] == "punjab"){ echo "selected"; }else {echo "";}?>>Punjab</option>
                                                        <option value="sindh" <?php if($user_row['state'] == "sindh"){ echo "selected"; }else {echo "";}?>>Sindh</option>
                                                        <option value="khyberpakhtunkhwa" <?php if($user_row['state'] == "khyberpakhtunkhwa"){ echo "selected"; }else {echo "";}?>>Khyber Pakhtunkhwa</option>
                                                        <option value="balochistan" <?php if($user_row['state'] == "balochistan"){ echo "selected"; }else {echo "";}?>>Balochistan</option>
                                                        <option value="gilgitbaltistan" <?php if($user_row['state'] == "gilgitbaltistan"){ echo "selected"; }else {echo "";}?>>Gilgit-Baltistan</option>
                                                        <option value="azadkashmir" <?php if($user_row['state'] == "azadkashmir"){ echo "selected"; }else {echo "";}?>>Azad Kashmir</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group mb-3">
                                                    <label class="text-gray-300" for="district">District</label>
                                                    <select class="form-control rounded-0" name="district" required>
                                                        <option value="Zila chunain" <?php if($user_row['district'] == "Zila chunain"){ echo "selected"; }else {echo "";}?>>Zila chunain</option>
                                                        <option value="karachi" <?php if($user_row['district'] == "karachi"){ echo "selected"; }else {echo "";}?>>Karachi</option>
                                                        <option value="hyderabad" <?php if($user_row['district'] == "hyderabad"){ echo "selected"; }else {echo "";}?>>Hyderabad</option>
                                                        <option value="mirpurkhas" <?php if($user_row['district'] == "mirpurkhas"){ echo "selected"; }else {echo "";}?>>Mirpur Khas</option>
                                                        <option value="sukkur" <?php if($user_row['district'] == "sukkur"){ echo "selected"; }else {echo "";}?>>Sukkur</option>
                                                        <option value="larkana" <?php if($user_row['district'] == "larkana"){ echo "selected"; }else {echo "";}?>>Larkana</option>
                                                        <option value="jamshoro" <?php if($user_row['district'] == "jamshoro"){ echo "selected"; }else {echo "";}?>>Jamshoro</option>
                                                        <option value="thatta" <?php if($user_row['district'] == "thatta"){ echo "selected"; }else {echo "";}?>>Thatta</option>
                                                        <option value="badin" <?php if($user_row['district'] == "badin"){ echo "selected"; }else {echo "";}?>>Badin</option>
                                                        <option value="tandoadam" <?php if($user_row['district'] == "tandoadam"){ echo "selected"; }else {echo "";}?>>Tando Adam</option>
                                                        <option value="umerkot" <?php if($user_row['district'] == "umerkot"){ echo "selected"; }else {echo "";}?>>Umerkot</option>
                                                        <option value="kasur" <?php if($user_row['district'] == "kasur"){ echo "selected"; }else {echo "";}?>>Kasur</option>
                                                        <option value="sheikhupura" <?php if($user_row['district'] == "sheikhupura"){ echo "selected"; }else {echo "";}?>>Sheikhupura</option>
                                                        <option value="nankanasahib" <?php if($user_row['district'] == "nankanasahib"){ echo "selected"; }else {echo "";}?>>Nankana Sahib</option>
                                                        <option value="okara" <?php if($user_row['district'] == "okara"){ echo "selected"; }else {echo "";}?>>Okara</option>
                                                        <option value="sahiwal" <?php if($user_row['district'] == "sahiwal"){ echo "selected"; }else {echo "";}?>>Sahiwal</option>
                                                        <option value="vehari" <?php if($user_row['district'] == "vehari"){ echo "selected"; }else {echo "";}?>>Vehari</option>
                                                        <option value="jhang" <?php if($user_row['district'] == "jhang"){ echo "selected"; }else {echo "";}?>>Jhang</option>
                                                        <option value="tobateksingh" <?php if($user_row['district'] == "tobateksingh"){ echo "selected"; }else {echo "";}?>>Toba Tek Singh</option>
                                                        <option value="chiniot" <?php if($user_row['district'] == "chiniot"){ echo "selected"; }else {echo "";}?>>Chiniot</option>
                                                        <option value="khushab" <?php if($user_row['district'] == "khushab"){ echo "selected"; }else {echo "";}?>>Khushab</option>
                                                        <option value="mianwali" <?php if($user_row['district'] == "mianwali"){ echo "selected"; }else {echo "";}?>>Mianwali</option>
                                                        <option value="bhakkar" <?php if($user_row['district'] == "bhakkar"){ echo "selected"; }else {echo "";}?>>Bhakkar</option>
                                                        <option value="mandibahauddin" <?php if($user_row['district'] == "mandibahauddin"){ echo "selected"; }else {echo "";}?>>Mandi Bahauddin</option>
                                                        <option value="sialkot" <?php if($user_row['district'] == "sialkot"){ echo "selected"; }else {echo "";}?>>Sialkot</option>
                                                        <option value="narowal" <?php if($user_row['district'] == "narowal"){ echo "selected"; }else {echo "";}?>>Narowal</option>
                                                        <option value="gujrat" <?php if($user_row['district'] == "gujrat"){ echo "selected"; }else {echo "";}?>>Gujrat</option>
                                                        <option value="hafizabad" <?php if($user_row['district'] == "hafizabad"){ echo "selected"; }else {echo "";}?>>Hafizabad</option>
                                                        <option value="dadu" <?php if($user_row['district'] == "dadu"){ echo "selected"; }else {echo "";}?>>Dadu</option>
                                                        <option value="khairpur" <?php if($user_row['district'] == "khairpur"){ echo "selected"; }else {echo "";}?>>Khairpur</option>
                                                        <option value="ghotki" <?php if($user_row['district'] == "ghotki"){ echo "selected"; }else {echo "";}?>>Ghotki</option>
                                                        <option value="jacobabad" <?php if($user_row['district'] == "jacobabad"){ echo "selected"; }else {echo "";}?>>Jacobabad</option>
                                                        <option value="shikarpur" <?php if($user_row['district'] == "shikarpur"){ echo "selected"; }else {echo "";}?>>Shikarpur</option>
                                                        <option value="kashmore" <?php if($user_row['district'] == "kashmore"){ echo "selected"; }else {echo "";}?>>Kashmore</option>
                                                        <option value="kandhkot" <?php if($user_row['district'] == "kandhkot"){ echo "selected"; }else {echo "";}?>>Kandhkot</option>
                                                        <option value="nowshera" <?php if($user_row['district'] == "nowshera"){ echo "selected"; }else {echo "";}?>>Nowshera</option>
                                                        <option value="mardan" <?php if($user_row['district'] == "mardan"){ echo "selected"; }else {echo "";}?>>Mardan</option>
                                                        <option value="swabi" <?php if($user_row['district'] == "swabi"){ echo "selected"; }else {echo "";}?>>Swabi</option>
                                                        <option value="charsadda" <?php if($user_row['district'] == "charsadda"){ echo "selected"; }else {echo "";}?>>Charsadda</option>
                                                        <option value="buner" <?php if($user_row['district'] == "buner"){ echo "selected"; }else {echo "";}?>>Buner</option>
                                                        <option value="haripur" <?php if($user_row['district'] == "haripur"){ echo "selected"; }else {echo "";}?>>Haripur</option>
                                                        <option value="swat" <?php if($user_row['district'] == "swat"){ echo "selected"; }else {echo "";}?>>Swat</option>
                                                        <option value="upperdir" <?php if($user_row['district'] == "upperdir"){ echo "selected"; }else {echo "";}?>>Upper Dir</option>
                                                        <option value="lowerdir" <?php if($user_row['district'] == "lowerdir"){ echo "selected"; }else {echo "";}?>>Lower Dir</option>
                                                        <option value="malakand" <?php if($user_row['district'] == "malakand"){ echo "selected"; }else {echo "";}?>>Malakand</option>
                                                        <option value="lakkimarwat" <?php if($user_row['district'] == "lakkimarwat"){ echo "selected"; }else {echo "";}?>>Lakki Marwat</option>
                                                        <option value="tank" <?php if($user_row['district'] == "tank"){ echo "selected"; }else {echo "";}?>>Tank</option>
                                                        <option value="lasbela" <?php if($user_row['district'] == "lasbela"){ echo "selected"; }else {echo "";}?>>Lasbela</option>
                                                        <option value="kech" <?php if($user_row['district'] == "kech"){ echo "selected"; }else {echo "";}?>>Kech</option>
                                                        <option value="gwadar" <?php if($user_row['district'] == "gwadar"){ echo "selected"; }else {echo "";}?>>Gwadar</option>
                                                        <option value="turbat" <?php if($user_row['district'] == "turbat"){ echo "selected"; }else {echo "";}?>>Turbat</option>
                                                        <option value="panjgur" <?php if($user_row['district'] == "panjgur"){ echo "selected"; }else {echo "";}?>>Panjgur</option>
                                                        <option value="khuzdar" <?php if($user_row['district'] == "khuzdar"){ echo "selected"; }else {echo "";}?>>Khuzdar</option>
                                                        <option value="nushki" <?php if($user_row['district'] == "nushki"){ echo "selected"; }else {echo "";}?>>Nushki</option>
                                                        <option value="chagai" <?php if($user_row['district'] == "chagai"){ echo "selected"; }else {echo "";}?>>Chagai</option>
                                                        <option value="pishin" <?php if($user_row['district'] == "pishin"){ echo "selected"; }else {echo "";}?>>Pishin</option>
                                                        <option value="zhob" <?php if($user_row['district'] == "zhob"){ echo "selected"; }else {echo "";}?>>Zhob</option>
                                                        <option value="qilaabdullah" <?php if($user_row['district'] == "qilaabdullah"){ echo "selected"; }else {echo "";}?>>Qila Abdullah</option>
                                                        <option value="killasaifullah" <?php if($user_row['district'] == "killasaifullah"){ echo "selected"; }else {echo "";}?>>Killa Saifullah</option>
                                                        <option value="mirpur" <?php if($user_row['district'] == "mirpur"){ echo "selected"; }else {echo "";}?>>Mirpur</option>
                                                        <option value="kotli" <?php if($user_row['district'] == "kotli"){ echo "selected"; }else {echo "";}?>>Kotli</option>
                                                        <option value="muzaffarabad" <?php if($user_row['district'] == "muzaffarabad"){ echo "selected"; }else {echo "";}?>>Muzaffarabad</option>
                                                        <option value="bhimber" <?php if($user_row['district'] == "bhimber"){ echo "selected"; }else {echo "";}?>>Bhimber</option>
                                                        <option value="neelum" <?php if($user_row['district'] == "neelum"){ echo "selected"; }else {echo "";}?>>Neelum</option>
                                                        <option value="poonch" <?php if($user_row['district'] == "poonch"){ echo "selected"; }else {echo "";}?>>Poonch</option>
                                                        <option value="sudhnoti" <?php if($user_row['district'] == "sudhnoti"){ echo "selected"; }else {echo "";}?>>Sudhnoti</option>
                                                        <option value="skardu" <?php if($user_row['district'] == "skardu"){ echo "selected"; }else {echo "";}?>>Skardu</option>
                                                        <option value="ghanche" <?php if($user_row['district'] == "ghanche"){ echo "selected"; }else {echo "";}?>>Ghanche</option>
                                                        <option value="kharmang" <?php if($user_row['district'] == "kharmang"){ echo "selected"; }else {echo "";}?>>Kharmang</option>
                                                        <option value="shigar" <?php if($user_row['district'] == "shigar"){ echo "selected"; }else {echo "";}?>>Shigar</option>
                                                        <option value="astore" <?php if($user_row['district'] == "astore"){ echo "selected"; }else {echo "";}?>>Astore</option>
                                                        <option value="diamer" <?php if($user_row['district'] == "diamer"){ echo "selected"; }else {echo "";}?>>Diamer</option>
                                                        <option value="hunzanagar" <?php if($user_row['district'] == "hunzanagar"){ echo "selected"; }else {echo "";}?>>Hunza-Nagar</option>
                                                        <option value="islamabad" <?php if($user_row['district'] == "islamabad"){ echo "selected"; }else {echo "";}?>>Islamabad</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group mb-3">
                                                    <label class="text-gray-300" for="villageTown">Village/Town</label>
                                                    <input type="text" class="form-control rounded-0" value="<?php echo $user_row['village_town'];?>" name="villageTown" required>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="text-right">
                                            <button type="submit" class="btn btn-primary rounded-0 py-2 float-end" name="add"><i class="bi bi-plus"></i> Update Profile</button>
                                        </div>
                                    </form>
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