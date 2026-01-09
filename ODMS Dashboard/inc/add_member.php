<?php 
    session_start();
    require_once('db_connect.php');
    $conn = connectToDatabase();

    if (isset($_POST['add'])) {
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

        $checkQuery = "SELECT * FROM members WHERE cnic='$cnic'";
        $checkResult = $conn->query($checkQuery);
    
        if ($checkResult->num_rows > 0) {
            $_SESSION['error'] = "This CNIC Already Exists";
            echo $_SESSION['error'];
            header('location: ../add_member.php');
        } else {

            $query = "SELECT * FROM users WHERE user_id = $user_id";
            $result = $conn->query($query);
            $row = mysqli_fetch_assoc($result);
            $user_type = $row['user_type'];
            $status = "";
            if($user_type === "Admin" || $user_type === "Employee"){
                $status = "Active";
            }else {
                $status = "Pending";
            }

            $insertQuery = "INSERT INTO members (`user_id`, `name_of_person`, `relationship_to_head`, `gender`, `date_of_birth`, `age`, `marital_status`, `religion`, `disability`, `sc_st_status`, `mother_tongue`, `literacy_status`, `work_last_year`, `occupation`, `industry_trade_services`, `class_of_work`, `qualification_type`, `country_name`, `state`, `district`, `village_town`, `cnic`, `contact`, `status`) VALUES ('$user_id', '$personName', '$relationshipToHead', '$gender', '$dateOfBirth', '$age', '$maritalStatus', '$religions', '$disability', '$casteTribe', '$motherTongue', '$literacyStatus', '$workLastYear', '$occupation', '$industryTradeServices', '$classOfWork', '$qualificationType', '$countryName', '$state', '$district', '$villageTown', '$cnic', '$contact', '$status')";

            if ($conn->query($insertQuery) === TRUE) {
                $_SESSION['success'] = "Member Added Successfully!";
                header('location: ../all_member.php');
            } else {
                $_SESSION['error'] = "Member Not Added";
                header('location: ../add_member.php');
            }
        }

    }
?>