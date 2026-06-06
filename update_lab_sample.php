<?php
include('db.php');
if (!isset($conn) && isset($con)) { $conn = $con; }

if(isset($_POST['id'])) {
    $id = mysqli_real_escape_string($conn, $_POST['id']);
    $name = mysqli_real_escape_string($conn, $_POST['patient_name']);
    $phone = mysqli_real_escape_string($conn, $_POST['patient_phone']);
    $lab = mysqli_real_escape_string($conn, $_POST['lab_name']);
    $details = mysqli_real_escape_string($conn, $_POST['sample_details']);
    $cost = mysqli_real_escape_string($conn, $_POST['cost']);
    $paid = mysqli_real_escape_string($conn, $_POST['paid_amount']);

    $sql = "UPDATE lab_samples SET 
            patient_name='$name', 
            patient_phone='$phone', 
            lab_name='$lab', 
            sample_details='$details', 
            cost='$cost', 
            paid_amount='$paid' 
            WHERE id='$id'";

    if(mysqli_query($conn, $sql)) {
        echo "success";
    } else {
        echo mysqli_error($conn);
    }
}
?>