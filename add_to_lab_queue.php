<?php
// add_to_lab_queue.php
session_start();
include('db.php');

if(isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    
    // Appointment details nikalna
    $res = mysqli_query($conn, "SELECT * FROM appointments WHERE id = '$id'");
    if($row = mysqli_fetch_assoc($res)) {
        $p_name = mysqli_real_escape_string($conn, $row['patient_name']);
        $p_phone = mysqli_real_escape_string($conn, $row['phone_number']);
        $h_id = $row['hospital_id'];

        // Lab Queue mein check karna ke pehle se to nahi hai
        $check = mysqli_query($conn, "SELECT id FROM lab_queue WHERE patient_name='$p_name' AND phone_number='$p_phone' AND request_status='Pending'");
        
        if(mysqli_num_rows($check) == 0) {
            mysqli_query($conn, "INSERT INTO lab_queue (patient_name, phone_number, hospital_id, request_status) 
                                 VALUES ('$p_name', '$p_phone', '$h_id', 'Pending')");
        }
        
        header("Location: lab_samples.php");
        exit();
    }
}
header("Location: dashboard.php");
?>