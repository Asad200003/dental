<?php
session_start();
include('db.php');
if (!isset($conn) && isset($con)) { $conn = $con; }

if(isset($_GET['hosp_id']) && !empty($_GET['hosp_id'])) {
    $hosp_id = mysqli_real_escape_string($conn, $_GET['hosp_id']);
    $date = mysqli_real_escape_string($conn, $_GET['date']);
    
    // Inputs from both Normal and Lab forms
    $exclude_id = isset($_GET['exclude_id']) ? mysqli_real_escape_string($conn, $_GET['exclude_id']) : '';
    $lab_id = isset($_GET['lab_id']) ? mysqli_real_escape_string($conn, $_GET['lab_id']) : ''; 
    $selected_time = isset($_GET['selected_time']) ? $_GET['selected_time'] : '';

    // Cleanup logic
    mysqli_query($conn, "DELETE FROM lab_appointments WHERE lab_entry_id NOT IN (SELECT id FROM lab_samples)");

    $h_res = mysqli_query($conn, "SELECT timing FROM hospitals WHERE id = '$hosp_id'");
    $h_data = mysqli_fetch_assoc($h_res);

    if($h_data && !empty($h_data['timing'])) {
        $parts = explode('-', $h_data['timing']); 
        $start = strtotime(trim($parts[0]));
        $end = strtotime(trim($parts[1]));
        if ($end <= $start) { $end = strtotime('+1 day', $end); }

        // 1. Normal Appointments (Red)
        $booked_main = [];
        $sql1 = "SELECT appointment_time FROM appointments WHERE hospital_id = '$hosp_id' AND appointment_date = '$date' AND status != 'Cancelled'";
        if(!empty($exclude_id)) { $sql1 .= " AND id != '$exclude_id'"; } 
        
        $res1 = mysqli_query($conn, $sql1);
        while($r = mysqli_fetch_assoc($res1)) { $booked_main[] = date("H:i", strtotime($r['appointment_time'])); }

        // 2. Lab Appointments (Blue)
        $booked_lab = [];
        $sql2 = "SELECT appointment_time FROM lab_appointments WHERE hospital_id = '$hosp_id' AND appointment_date = '$date' AND status != 'Cancelled'";
        if(!empty($lab_id)) { $sql2 .= " AND lab_entry_id != '$lab_id'"; } 

        $res2 = mysqli_query($conn, $sql2);
        while($r = mysqli_fetch_assoc($res2)) { $booked_lab[] = date("H:i", strtotime($r['appointment_time'])); }

        echo '<option value="">Select Time Slot</option>';
        $current = $start;
        while($current < $end) {
            $time_val = date("H:i", $current);
            $time_text = date("h:i A", $current);
            $is_selected = ($time_val == $selected_time) ? 'selected' : '';

            // --- PRIORITY LOGIC ---

            // A. CURRENT SELECTION (Jo edit ho raha hai)
            if ($time_val == $selected_time) {
                if (!empty($exclude_id)) {
                    // Normal edit mode
                    echo "<option value='$time_val' $is_selected style='background:#ffebee; color:red;'>$time_text (Current)</option>";
                } else {
                    // Lab edit mode
                    echo "<option value='$time_val' $is_selected style='background:#e3f2fd; color:blue;'>$time_text (Current)</option>";
                }
            } 
            // B. ALREADY BOOKED IN LAB (Hamesha Blue rahega, chahe normal form ho ya lab form)
            elseif (in_array($time_val, $booked_lab)) {
                echo "<option value='$time_val' disabled style='background:#e3f2fd; color:blue;'>$time_text (Lab Slot)</option>";
            } 
            // C. ALREADY BOOKED IN NORMAL (Hamesha Red rahega)
            elseif (in_array($time_val, $booked_main)) {
                echo "<option value='$time_val' disabled style='background:#ffebee; color:red;'>$time_text (Booked)</option>";
            } 
            // D. AVAILABLE
            else {
                echo "<option value='$time_val'>$time_text</option>";
            }

            $current = strtotime('+30 minutes', $current);
        }
    }
}
?>