<?php

session_start();if(!isset($_SESSION['doctor_auth'])){

header("Location: login.php");

exit();

}

include('db.php');


if (!isset($conn) && isset($con)) { $conn = $con; }


if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}


if(isset($_POST['id']) && !empty($_POST['id'])){
    
    
    $id = mysqli_real_escape_string($conn, $_POST['id']);
    
    
    $sql = "DELETE FROM appointments WHERE id = '$id'";
    
    if(mysqli_query($conn, $sql)){
       
        echo "success";
    } else {
        
        echo "Database Error: " . mysqli_error($conn);
    }
} else {
   
    echo "ID not found";
}


mysqli_close($conn);
?>