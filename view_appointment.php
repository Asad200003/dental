<?php
session_start();

if(!isset($_SESSION['doctor_auth'])){
    header("Location: login.php");
    exit();
}
include('db.php'); 


$id = isset($_GET['id']) ? mysqli_real_escape_string($conn, $_GET['id']) : 0;

if(isset($_POST['confirm'])) {
    mysqli_query($conn, "UPDATE appointments SET status='Confirmed' WHERE id='$id'");
    echo "<script>alert('Thank you! Your appointment is confirmed.'); window.location.href='confirm_page.php?id=$id';</script>";
}

$res = mysqli_query($conn, "SELECT a.*, h.name as h_name FROM appointments a JOIN hospitals h ON a.hospital_id = h.id WHERE a.id = '$id'");
$data = mysqli_fetch_assoc($res);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <?php include('meta_icons.php'); ?>
    <title>Confirm Appointment</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5 text-center" style="max-width: 500px;">
        <div class="card shadow-sm border-0 p-4" style="border-radius: 15px;">
            <?php if($data): ?>
                <h4 class="fw-bold text-primary">Hello, <?php echo htmlspecialchars($data['patient_name']); ?>!</h4>
                <p class="text-muted">Your appointment is scheduled at <br><b><?php echo htmlspecialchars($data['h_name']); ?></b></p>
                <div class="bg-light p-3 rounded mb-3">
                    <span class="d-block">Date: <b><?php echo date('d M, Y', strtotime($data['appointment_date'])); ?></b></span>
                    <span class="d-block">Time: <b><?php echo date('h:i A', strtotime($data['appointment_time'])); ?></b></span>
                </div>
                
                <hr>
                
                <?php if($data['status'] !== 'Confirmed'): ?>
                    <form method="POST">
                        <button name="confirm" class="btn btn-primary btn-lg w-100 shadow-sm">Confirm My Arrival</button>
                    </form>
                <?php else: ?>
                    <div class="alert alert-success border-0 py-3">
                        <i class="bi bi-check-circle-fill me-2"></i> Appointment Already Confirmed
                    </div>
                <?php endif; ?>
            <?php else: ?>
                <div class="alert alert-danger">Appointment not found.</div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>