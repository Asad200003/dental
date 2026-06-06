<?php

session_start();if(!isset($_SESSION['doctor_auth'])){

header("Location: login.php");

exit();

}
include('db.php');
if(isset($_POST['id']) && isset($_POST['status'])){
    $id = mysqli_real_escape_string($conn, $_POST['id']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    mysqli_query($conn, "UPDATE appointments SET status='$status' WHERE id='$id'");
    echo "success";
}
?>