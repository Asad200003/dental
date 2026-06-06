<?php
session_start();
if(!isset($_SESSION['doctor_auth'])){ header("Location: login.php"); exit(); }
include('db.php');
if (!isset($conn) && isset($con)) { $conn = $con; }

if(isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    
    $query = "SELECT a.*, h.name as h_name FROM appointments a JOIN hospitals h ON a.hospital_id = h.id WHERE a.id = '$id'";
    $res = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($res);

    if($row) {
        $saved_time = date('h:i A', strtotime($row['appointment_time']));
        $a_date = date('Y-m-d', strtotime($row['appointment_date']));
?>
    <div class="modal-header border-0 pb-0 pt-2 px-3">
        <h6 class="fw-bold text-dark mb-0">View Appointment Details</h6>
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
                <input type="text" class="form-control form-control-sm shadow-sm bg-light" value="<?php echo $row['age']; ?>" readonly>
            </div>
            <div class="col-6">
                <label class="form-label mb-0 fw-bold text-muted text-uppercase" style="font-size: 9px;">Gender</label>
                <input type="text" class="form-control form-control-sm shadow-sm bg-light" value="<?php echo $row['gender']; ?>" readonly>
            </div>
        </div>

        <div class="mb-1">
            <label class="form-label mb-0 fw-bold text-muted text-uppercase" style="font-size: 9px;">WhatsApp Number</label>
            <input type="text" class="form-control form-control-sm shadow-sm bg-light" value="<?php echo htmlspecialchars($row['phone_number']); ?>" readonly>
        </div>

        <div class="mb-1">
            <label class="form-label mb-0 fw-bold text-muted text-uppercase" style="font-size: 9px;">Procedure</label>
            <input type="text" class="form-control form-control-sm shadow-sm bg-light" value="<?php echo $row['procedure_name'] ?: '--'; ?>" readonly>
        </div>

        <div class="mb-3">
            <label class="form-label mb-0 fw-bold text-muted text-uppercase" style="font-size: 9px;">Price (Rs.)</label>
            <input type="text" class="form-control form-control-sm shadow-sm bg-light" value="<?php echo number_format($row['price']); ?>" readonly>
        </div>

        <div class="d-grid">
            <button type="button" class="btn btn-secondary py-1 fw-bold shadow-sm" data-bs-dismiss="modal" style="font-size: 13px; height: 38px;">
                Close
            </button>
        </div>
    </div>
<?php
    }
}
?>