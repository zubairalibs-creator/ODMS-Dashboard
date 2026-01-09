<?php 
    session_start();
    require_once('db_connect.php');
    $conn = connectToDatabase();

    if(isset($_POST['submit'])){
        $member_id = $_POST['member_id'];
        $user_id = $_POST['user_id'];
        $status = $_POST['status'];
        $reason = $_POST['reason'];

        $updateQuery = "UPDATE `members` SET `status`='$status', `reason`='$reason' WHERE `member_id`='$member_id' AND `user_id`='$user_id'";

        if ($conn->query($updateQuery) === TRUE) {
            $_SESSION['success'] = "Member Status Updated Successfully!";
            header("location: ../view_member.php?mem_id=$member_id&&user_id=$user_id");
            exit();
        } else {
            $_SESSION['error'] = "Member Status Not Updated";
            header("location: ../view_member.php?mem_id=$member_id&&user_id=$user_id");
            exit();
        }
    }
?>