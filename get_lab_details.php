<?php
session_start();
if(!isset($_SESSION['doctor_auth'])){ header("Location: login.php"); exit(); }
include('db.php');
if (!isset($conn) && isset($con)) { $conn = $con; }

if(isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    
    // Lab details query with Appointment date/time and Hospital name
    $query = "SELECT ls.*, la.appointment_date, la.appointment_time, h.name as h_name 
              FROM lab_samples ls 
              JOIN lab_appointments la ON ls.id = la.lab_entry_id 
              JOIN hospitals h ON la.hospital_id = h.id 
              WHERE ls.id = '$id'";
              
    $res = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($res);

    if($row) {
        $saved_time = date('h:i A', strtotime($row['appointment_time']));
        $a_date = date('Y-m-d', strtotime($row['appointment_date']));
        
        // Age aur Gender fetch karne ke liye
        $p_phone = $row['patient_phone'];
        $extra_q = mysqli_query($conn, "SELECT age, gender FROM appointments WHERE phone_number = '$p_phone' LIMIT 1");
        $extra = mysqli_fetch_assoc($extra_q);
        $age = $extra['age'] ?? '--';
        $gender = $extra['gender'] ?? '--';
?>
    <div class="modal-header border-0 pb-0 pt-2 px-3">
        <h6 class="fw-bold text-dark mb-0">View Lab Details</h6>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" style="font-size: 0.8rem;"></button>
    </div>
    
    <div class="px-3 pt-2 pb-5 pb-md-2">
        
        <div class="mb-1">
            <label class="form-label mb-0 fw-bold text-muted text-uppercase" style="font-size: 9px;">Hospital Location</label>
            <input type="text" class="form-control form-control-sm shadow-sm bg-light" value="<?php echo $row['h_name']; ?>" readonly>
        </div>

        <div class="row g-2 mb-1">
            <div class="col-6">
                <label class="form-label mb-0 fw-bold text-muted text-uppercase" style="font-size: 9px;">Date</label>
                <input type="date" class="form-control form-control-sm shadow-sm bg-light" value="<?php echo $a_date; ?>" readonly>
            </div>
            <div class="col-6">
                <label class="form-label mb-0 fw-bold text-muted text-uppercase" style="font-size: 9px;">Time Slot</label>
                <input type="text" class="form-control form-control-sm shadow-sm bg-light" value="<?php echo $saved_time; ?>" readonly>
            </div>
        </div>

        <div class="mb-1">
            <label class="form-label mb-0 fw-bold text-muted text-uppercase" style="font-size: 9px;">Patient Name</label>
            <input type="text" class="form-control form-control-sm shadow-sm bg-light" value="<?php echo htmlspecialchars($row['patient_name']); ?>" readonly>
        </div>

        <div class="row g-2 mb-1">
            <div class="col-6">
                <label class="form-label mb-0 fw-bold text-muted text-uppercase" style="font-size: 9px;">Age</label>
                <input type="text" class="form-control form-control-sm shadow-sm bg-light" value="<?php echo $age; ?>" readonly>
            </div>
            <div class="col-6">
                <label class="form-label mb-0 fw-bold text-muted text-uppercase" style="font-size: 9px;">Gender</label>
                <input type="text" class="form-control form-control-sm shadow-sm bg-light" value="<?php echo $gender; ?>" readonly>
            </div>
        </div>

        <div class="mb-1">
            <label class="form-label mb-0 fw-bold text-muted text-uppercase" style="font-size: 9px;">WhatsApp Number</label>
            <input type="text" class="form-control form-control-sm shadow-sm bg-light" value="<?php echo htmlspecialchars($row['patient_phone']); ?>" readonly>
        </div>

        <div class="mb-1">
            <label class="form-label mb-0 fw-bold text-muted text-uppercase" style="font-size: 9px;">Sample Details & Units</label>
            <input type="text" class="form-control form-control-sm shadow-sm bg-light" value="<?php echo $row['sample_details'] . ' ('.$row['units'].' Units)'; ?>" readonly>
        </div>

        <div class="mb-3">
            <label class="form-label mb-0 fw-bold text-muted text-uppercase" style="font-size: 9px;">Price (Rs.)</label>
            <input type="text" class="form-control form-control-sm shadow-sm bg-light" value="<?php echo number_format($row['cost']); ?>" readonly>
        </div>

        <div class="d-grid">
            <button type="button" class="btn btn-secondary py-1 fw-bold shadow-sm" data-bs-dismiss="modal" style="font-size: 13px; height: 38px;">
                Close
            </button>
        </div>
    </div>
<?php
    } else {
        echo "<div class='p-3 text-center'>No record found.</div>";
    }
}
?>