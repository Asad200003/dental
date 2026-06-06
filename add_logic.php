<?php
session_start();
if(!isset($_SESSION['doctor_auth'])){
    header("Location: login.php");
    exit();
}

include('db.php');

if(isset($_POST['hosp_id']) && isset($_POST['p_name'])){
    $name = mysqli_real_escape_string($conn, $_POST['p_name']);
    $phone = mysqli_real_escape_string($conn, $_POST['p_phone']);
    $date = mysqli_real_escape_string($conn, $_POST['a_date']);
    $time = mysqli_real_escape_string($conn, $_POST['a_time']);
    $hosp_id = mysqli_real_escape_string($conn, $_POST['hosp_id']);
    $procedure = mysqli_real_escape_string($conn, $_POST['procedure']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $age = mysqli_real_escape_string($conn, $_POST['p_age']);
    $gender = mysqli_real_escape_string($conn, $_POST['p_gender']);
    
    $status = "Confirmed";

    
    $day_of_appointment = date('D', strtotime($date));
    
    $hosp_check = mysqli_query($conn, "SELECT days FROM hospitals WHERE id = '$hosp_id'");
    $hosp_data = mysqli_fetch_assoc($hosp_check);
    $available_days = explode(', ', $hosp_data['days']);

    if (!in_array($day_of_appointment, $available_days)) {
      
        echo "Doctor is not available at this hospital on " . date('l', strtotime($date));
        exit();
    }
    
    $check_sql = "SELECT id FROM appointments WHERE appointment_date = '$date' AND appointment_time = '$time' AND hospital_id = '$hosp_id' AND status != 'Cancelled'";
    $check_res = mysqli_query($conn, $check_sql);

    if(mysqli_num_rows($check_res) > 0) {
        echo "booked";
        exit();
    }

    $sql = "INSERT INTO appointments (patient_name, age, gender, phone_number, appointment_date, appointment_time, hospital_id, procedure_name, price, status) 
            VALUES ('$name', '$age', '$gender', '$phone', '$date', '$time', '$hosp_id', '$procedure', '$price', '$status')";

    if(mysqli_query($conn, $sql)){
        echo "success";
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
        exit();
    }
} else {
    echo "Missing Data";
    exit();
}
?>