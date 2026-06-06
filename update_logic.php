<?php
session_start();
if(!isset($_SESSION['doctor_auth'])){ header("Location: login.php"); exit(); }
include('db.php');
if (!isset($conn) && isset($con)) { $conn = $con; }


ob_start(); 

if(isset($_POST['id'])){
    $id        = mysqli_real_escape_string($conn, $_POST['id']);
    $name      = mysqli_real_escape_string($conn, $_POST['p_name']);
    $phone     = mysqli_real_escape_string($conn, $_POST['p_phone']);
    $date      = mysqli_real_escape_string($conn, $_POST['a_date']);
    $time      = mysqli_real_escape_string($conn, $_POST['a_time']);
    $hosp_id   = mysqli_real_escape_string($conn, $_POST['hosp_id']);
    $procedure = mysqli_real_escape_string($conn, $_POST['procedure']);
    $price     = mysqli_real_escape_string($conn, $_POST['price']);
    $age       = mysqli_real_escape_string($conn, $_POST['p_age']);
    $gender    = mysqli_real_escape_string($conn, $_POST['p_gender']);

   
    $day_short = strtolower(date('D', strtotime($date))); 
    
    $h_query = mysqli_query($conn, "SELECT days FROM hospitals WHERE id = '$hosp_id'");
    $h_row = mysqli_fetch_assoc($h_query);
    $allowed_days = strtolower($h_row['days']);

    if (strpos($allowed_days, $day_short) === false) {
        ob_clean();
        echo "Doctor not available on " . date('l', strtotime($date));
        exit();
    }

   
    $check_sql = "SELECT id FROM appointments 
                  WHERE appointment_date = '$date' 
                  AND appointment_time = '$time' 
                  AND hospital_id = '$hosp_id' 
                  AND status != 'Cancelled' 
                  AND id != '$id'"; 
    
    $check_res = mysqli_query($conn, $check_sql);

    if(mysqli_num_rows($check_res) > 0) {
        ob_clean();
        echo "booked";
        exit();
    }

    
    $sql = "UPDATE appointments SET 
            patient_name='$name', 
            age='$age', 
            gender='$gender', 
            phone_number='$phone', 
            appointment_date='$date', 
            appointment_time='$time', 
            hospital_id='$hosp_id', 
            procedure_name='$procedure', 
            price='$price' 
            WHERE id='$id'";

    if(mysqli_query($conn, $sql)){
        ob_clean();
        echo "success"; 
    } else {
        ob_clean();
        echo "Error: " . mysqli_error($conn);
    }
}
?>