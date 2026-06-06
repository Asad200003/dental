<?php
include('db.php');
$q = mysqli_real_escape_string($conn, $_GET['q']);
$hosp_id = mysqli_real_escape_string($conn, $_GET['hosp_id']);

// Sirf wahi patients jo is hospital mein pehle aa chuke hain
$sql = "SELECT patient_name, phone_number, gender FROM appointments 
        WHERE hospital_id = '$hosp_id' AND patient_name LIKE '%$q%' 
        GROUP BY phone_number LIMIT 5";
$res = mysqli_query($conn, $sql);

if(mysqli_num_rows($res) > 0) {
    while($row = mysqli_fetch_assoc($res)) {
        echo "<div class='suggestion-item' 
                data-name='{$row['patient_name']}' 
                data-phone='{$row['phone_number']}' 
                data-gender='{$row['gender']}'>
                <strong>{$row['patient_name']}</strong> <br>
                <small class='text-muted'>{$row['phone_number']}</small>
              </div>";
    }
} else {
    echo "<div class='p-2 small text-muted italic'>New Patient</div>";
}
?>