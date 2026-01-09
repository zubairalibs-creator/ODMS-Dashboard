<?php 
    session_start();
    require_once('db_connect.php');
    $conn = connectToDatabase();

    if (isset($_POST['add'])) {
        $profile_id = mysqli_real_escape_string($conn, $_POST['profile_id']);
        $user_id = mysqli_real_escape_string($conn, $_POST['user_id']);
        $personName = mysqli_real_escape_string($conn, $_POST['personName']);
        $relationshipToHead = mysqli_real_escape_string($conn, $_POST['relationshipToHead']);
        $gender = mysqli_real_escape_string($conn, $_POST['gender']);
        $dateOfBirth = mysqli_real_escape_string($conn, $_POST['dateOfBirth']);
        $age = mysqli_real_escape_string($conn, $_POST['age']);
        $maritalStatus = mysqli_real_escape_string($conn, $_POST['maritalStatus']);
        $religions = mysqli_real_escape_string($conn, $_POST['religions']);
        $disability = mysqli_real_escape_string($conn, $_POST['disability']);
        $casteTribe = mysqli_real_escape_string($conn, $_POST['casteTribe']);
        $motherTongue = mysqli_real_escape_string($conn, $_POST['motherTongue']);
        $literacyStatus = mysqli_real_escape_string($conn, $_POST['literacyStatus']);
        $workLastYear = mysqli_real_escape_string($conn, $_POST['workLastYear']);
        $occupation = mysqli_real_escape_string($conn, $_POST['occupation']);
        $industryTradeServices = mysqli_real_escape_string($conn, $_POST['industryTradeServices']);
        $classOfWork = mysqli_real_escape_string($conn, $_POST['classOfWork']);
        $qualificationType = mysqli_real_escape_string($conn, $_POST['qualificationType']);
        $countryName = mysqli_real_escape_string($conn, $_POST['countryName']);
        $state = mysqli_real_escape_string($conn, $_POST['state']);
        $district = mysqli_real_escape_string($conn, $_POST['district']);
        $villageTown = mysqli_real_escape_string($conn, $_POST['villageTown']);
        $cnic = mysqli_real_escape_string($conn, $_POST['cnic']);
        $contact = mysqli_real_escape_string($conn, $_POST['contact']);

        $updateQuery = "UPDATE profiles SET 
                name_of_person = '$personName',
                relationship_to_head = '$relationshipToHead',
                gender = '$gender',
                date_of_birth = '$dateOfBirth',
                age = $age,
                marital_status = '$maritalStatus',
                religion = '$religions',
                disability = '$disability',
                sc_st_status = '$casteTribe',
                mother_tongue = '$motherTongue',
                literacy_status = '$literacyStatus',
                work_last_year = '$workLastYear',
                occupation = '$occupation',
                industry_trade_services = '$industryTradeServices',
                class_of_work = '$classOfWork',
                qualification_type = '$qualificationType',
                country_name = '$countryName',
                state = '$state',
                district = '$district',
                village_town = '$villageTown',
                contact = '$contact',
                cnic = '$cnic'
            WHERE profile_id = $profile_id";
        if ($conn->query($updateQuery) === TRUE) {
            $_SESSION['success'] = "Profile Added Successfully!";
            header('location: ../profile.php');
        } else {
            $_SESSION['error'] = "Profile Not Added";
            header('location: ../profile.php');
        }
    }
?>