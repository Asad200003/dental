<?php
session_start();
if(!isset($_SESSION['doctor_auth'])){
    header("Location: login.php");
    exit();
}
include('db.php');


function hasDayClash($days1_str, $days2_str) {
    
    $arr1 = array_map('trim', explode(',', $days1_str));
    $arr2 = array_map('trim', explode(',', $days2_str));
    $common_days = array_intersect($arr1, $arr2);
    return count($common_days) > 0;
}


if (isset($_POST['add_hosp'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $start_time = $_POST['start_time']; 
    $end_time = $_POST['end_time'];    
    $full_timing = $start_time . " - " . $end_time;
    
   
    $days_str = isset($_POST['days']) ? implode(', ', $_POST['days']) : 'None';

    if ($start_time >= $end_time) {
        header("Location: hospitals.php?msg=invalid_range");
        exit();
    }

    
    $check_query = "SELECT * FROM hospitals WHERE 
                    status = 'active' AND
                    ('$start_time' < end_t) AND 
                    ('$end_time' > start_t)";
    
    $check_res = mysqli_query($conn, $check_query);
    $clash_found = false;
    $clash_name = "";

    
    while ($row = mysqli_fetch_assoc($check_res)) {
        if (hasDayClash($days_str, $row['days'])) {
            $clash_found = true;
            $clash_name = $row['name'];
            break;
        }
    }

    if ($clash_found) {
        header("Location: hospitals.php?msg=clash&clash_with=" . urlencode($clash_name));
        exit();
    } else {
        $sql = "INSERT INTO hospitals (name, timing, days, start_t, end_t, status) 
                VALUES ('$name', '$full_timing', '$days_str', '$start_time', '$end_time', 'active')";
        if (mysqli_query($conn, $sql)) {
            header("Location: hospitals.php?msg=added");
            exit();
        }
    }
}


if (isset($_POST['update_hosp'])) {
    $id = mysqli_real_escape_string($conn, $_POST['id']);
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $start_time = $_POST['start_time']; 
    $end_time = $_POST['end_time'];    
    $full_timing = $start_time . " - " . $end_time;
    $days_str = isset($_POST['days']) ? implode(', ', $_POST['days']) : 'None';

    if ($start_time >= $end_time) {
        header("Location: hospitals.php?msg=invalid_range");
        exit();
    }

    
    $check_query = "SELECT * FROM hospitals WHERE 
                    status = 'active' AND id != '$id' AND
                    ('$start_time' < end_t) AND 
                    ('$end_time' > start_t)";
    
    $check_res = mysqli_query($conn, $check_query);
    $clash_found = false;
    $clash_name = "";

    while ($row = mysqli_fetch_assoc($check_res)) {
        if (hasDayClash($days_str, $row['days'])) {
            $clash_found = true;
            $clash_name = $row['name'];
            break;
        }
    }

    if ($clash_found) {
        header("Location: hospitals.php?msg=clash&clash_with=" . urlencode($clash_name));
        exit();
    } else {
        $sql = "UPDATE hospitals SET 
                name='$name', timing='$full_timing', days='$days_str', 
                start_t='$start_time', end_t='$end_time' 
                WHERE id='$id'";
        if (mysqli_query($conn, $sql)) {
            header("Location: hospitals.php?msg=updated");
            exit();
        }
    }
}


if (isset($_GET['delete'])) {
    $id = mysqli_real_escape_string($conn, $_GET['delete']);
    $query = "UPDATE hospitals SET status = 'inactive' WHERE id = '$id'";
    if (mysqli_query($conn, $query)) {
        header("Location: hospitals.php?msg=deleted");
    }
    exit();
}
?>