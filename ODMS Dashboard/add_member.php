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
                        <h1 class="h3 mb-0 text-white"><i class="bi bi-person-fill-add"></i> Add Member</h1>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <!-- DataTales Example -->
                            <div class="card shadow mb-4">
                                <div class="card-body">
                                <form action="inc/add_member.php" method="POST">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-group mb-3">
                                                <label class="text-gray-300" for="personName">Name of The Person</label>
                                                <input type="hidden" class="form-control rounded-0" name="user_id" value="<?php echo $user_id;?>" required>
                                                <input type="text" class="form-control rounded-0" name="personName" required>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group mb-3">
                                                <label class="text-gray-300" for="relationshipToHead">Relationship To Head</label>
                                                <input type="text" class="form-control rounded-0" name="relationshipToHead" required>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group mb-3">
                                                <label class="text-gray-300" for="gender">Gender</label>
                                                <select class="form-control rounded-0" name="gender" required>
                                                    <option value="male">Male</option>
                                                    <option value="female">Female</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group mb-3">
                                                <label class="text-gray-300" for="dateOfBirth">Date Of Birth</label>
                                                <input type="date" class="form-control rounded-0" name="dateOfBirth" required>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group mb-3">
                                                <label class="text-gray-300" for="age">Age (In Completed Years)</label>
                                                <input type="number" class="form-control rounded-0" name="age" required>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group mb-3">
                                                <label class="text-gray-300" for="cnic">CNIC</label>
                                                <input type="text" class="form-control rounded-0" name="cnic" required>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group mb-3">
                                                <label class="text-gray-300" for="maritalStatus">Current Marital Status</label>
                                                <select class="form-control rounded-0" name="maritalStatus" required>
                                                    <option value="Single">Single</option>
                                                    <option value="Married">Married</option>
                                                    <option value="Divorced">Divorced</option>
                                                    <option value="Widowed">Widowed</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group mb-3">
                                                <label class="text-gray-300" for="contact">Contact Number</label>
                                                <input type="text" class="form-control rounded-0" name="contact" required>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group mb-3">
                                                <label class="text-gray-300" for="religions">Religions</label>
                                                <input type="text" class="form-control rounded-0" name="religions" required>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group mb-3">
                                                <label class="text-gray-300" for="disability">Disability (Yes/No)</label>
                                                <select class="form-control rounded-0" name="disability" required>
                                                    <option value="yes">Yes</option>
                                                    <option value="no">No</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group mb-3">
                                                <label class="text-gray-300" for="casteTribe">Scheduled Caste (SC)/Scheduled Tribe (ST) (Yes/No)</label>
                                                <select class="form-control rounded-0" name="casteTribe" required>
                                                    <option value="yes">Yes</option>
                                                    <option value="no">No</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group mb-3">
                                                <label class="text-gray-300" for="motherTongue">Mother Tongue</label>
                                                <input type="text" class="form-control rounded-0" name="motherTongue" required>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group mb-3">
                                                <label class="text-gray-300" for="literacyStatus">Literacy Status (Literacy / Illiteracy)</label>
                                                <select class="form-control rounded-0" name="literacyStatus" required>
                                                    <option value="Literacy">Literacy</option>
                                                    <option value="Illiteracy">Illiteracy</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group mb-3">
                                                <label class="text-gray-300" for="workLastYear">Work (any time during last year)</label>
                                                <select class="form-control rounded-0" name="workLastYear" required>
                                                    <option value="Worked More Than 6 Months">Worked More Than 6 Months</option>
                                                    <option value="Worked Less Than 6 Months">Worked Less Than 6 Months</option>
                                                    <option value="Non Worker">Non Worker</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group mb-3">
                                                <label class="text-gray-300" for="occupation">Occupation</label>
                                                <input type="text" class="form-control rounded-0" name="occupation" required>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group mb-3">
                                                <label class="text-gray-300" for="industryTradeServices">Nature of Industry Trade or Services</label>
                                                <input type="text" class="form-control rounded-0" name="industryTradeServices" required>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group mb-3">
                                                <label class="text-gray-300" for="classOfWork">Class of Work</label>
                                                <input type="text" class="form-control rounded-0" name="classOfWork" required>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group mb-3">
                                                <label class="text-gray-300" for="qualificationType">Qualification Type</label>
                                                <select class="form-control rounded-0" name="qualificationType" required>
                                                    <option value="SSC">SSC</option>
                                                    <option value="HSC">HSC</option>
                                                    <option value="Graduate">Graduate</option>
                                                    <option value="PostGraduate">Post Graduate</option>
                                                    <option value="PhD">PhD</option>
                                                    <option value="LowestQualification">Lowest Qualification</option>
                                                    <option value="HighestQualification">Highest Qualification</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group mb-3">
                                                <label class="text-gray-300" for="countryName">Country Name</label>
                                                <input type="text" class="form-control rounded-0" name="countryName" required>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group mb-3">
                                                <label class="text-gray-300" for="state">State</label>
                                                <select class="form-control rounded-0" name="state" required>
                                                    <option value="">Select a State</option>
                                                    <option value="punjab">Punjab</option>
                                                    <option value="sindh">Sindh</option>
                                                    <option value="khyberpakhtunkhwa">Khyber Pakhtunkhwa</option>
                                                    <option value="balochistan">Balochistan</option>
                                                    <option value="gilgitbaltistan">Gilgit-Baltistan</option>
                                                    <option value="azadkashmir">Azad Kashmir</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group mb-3">
                                                <label class="text-gray-300" for="district">District</label>
                                                <select class="form-control rounded-0" name="district" required>
                                                <option value="">Select a District</option>
                                                    <option value="">Zila chunain</option>
                                                    <option value="karachi">Karachi</option>
                                                    <option value="hyderabad">Hyderabad</option>
                                                    <option value="mirpurkhas">Mirpur Khas</option>
                                                    <option value="sukkur">Sukkur</option>
                                                    <option value="larkana">Larkana</option>
                                                    <option value="jamshoro">Jamshoro</option>
                                                    <option value="thatta">Thatta</option>
                                                    <option value="badin">Badin</option>
                                                    <option value="tandoadam">Tando Adam</option>
                                                    <option value="umerkot">Umerkot</option>
                                                    <option value="kasur">Kasur</option>
                                                    <option value="sheikhupura">Sheikhupura</option>
                                                    <option value="nankanasahib">Nankana Sahib</option>
                                                    <option value="okara">Okara</option>
                                                    <option value="sahiwal">Sahiwal</option>
                                                    <option value="vehari">Vehari</option>
                                                    <option value="jhang">Jhang</option>
                                                    <option value="tobateksingh">Toba Tek Singh</option>
                                                    <option value="chiniot">Chiniot</option>
                                                    <option value="khushab">Khushab</option>
                                                    <option value="mianwali">Mianwali</option>
                                                    <option value="bhakkar">Bhakkar</option>
                                                    <option value="mandibahauddin">Mandi Bahauddin</option>
                                                    <option value="sialkot">Sialkot</option>
                                                    <option value="narowal">Narowal</option>
                                                    <option value="gujrat">Gujrat</option>
                                                    <option value="hafizabad">Hafizabad</option>
                                                    <option value="dadu">Dadu</option>
                                                    <option value="khairpur">Khairpur</option>
                                                    <option value="ghotki">Ghotki</option>
                                                    <option value="jacobabad">Jacobabad</option>
                                                    <option value="shikarpur">Shikarpur</option>
                                                    <option value="kashmore">Kashmore</option>
                                                    <option value="kandhkot">Kandhkot</option>
                                                    <option value="nowshera">Nowshera</option>
                                                    <option value="mardan">Mardan</option>
                                                    <option value="swabi">Swabi</option>
                                                    <option value="charsadda">Charsadda</option>
                                                    <option value="buner">Buner</option>
                                                    <option value="haripur">Haripur</option>
                                                    <option value="swat">Swat</option>
                                                    <option value="upperdir">Upper Dir</option>
                                                    <option value="lowerdir">Lower Dir</option>
                                                    <option value="malakand">Malakand</option>
                                                    <option value="lakkimarwat">Lakki Marwat</option>
                                                    <option value="tank">Tank</option>
                                                    <option value="lasbela">Lasbela</option>
                                                    <option value="kech">Kech</option>
                                                    <option value="gwadar">Gwadar</option>
                                                    <option value="turbat">Turbat</option>
                                                    <option value="panjgur">Panjgur</option>
                                                    <option value="khuzdar">Khuzdar</option>
                                                    <option value="nushki">Nushki</option>
                                                    <option value="chagai">Chagai</option>
                                                    <option value="pishin">Pishin</option>
                                                    <option value="zhob">Zhob</option>
                                                    <option value="qilaabdullah">Qila Abdullah</option>
                                                    <option value="killasaifullah">Killa Saifullah</option>
                                                    <option value="mirpur">Mirpur</option>
                                                    <option value="kotli">Kotli</option>
                                                    <option value="muzaffarabad">Muzaffarabad</option>
                                                    <option value="bhimber">Bhimber</option>
                                                    <option value="neelum">Neelum</option>
                                                    <option value="poonch">Poonch</option>
                                                    <option value="sudhnoti">Sudhnoti</option>
                                                    <option value="skardu">Skardu</option>
                                                    <option value="ghanche">Ghanche</option>
                                                    <option value="kharmang">Kharmang</option>
                                                    <option value="shigar">Shigar</option>
                                                    <option value="astore">Astore</option>
                                                    <option value="diamer">Diamer</option>
                                                    <option value="hunzanagar">Hunza-Nagar</option>
                                                    <option value="islamabad">Islamabad</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group mb-3">
                                                <label class="text-gray-300" for="villageTown">Village/Town</label>
                                                <input type="text" class="form-control rounded-0" name="villageTown" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <button type="submit" class="btn btn-primary rounded-0 py-2 float-end" name="add"><i class="bi bi-plus"></i> Add Member</button>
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