<?php
include('db.php');
if (!isset($conn) && isset($con)) { $conn = $con; }
if(!isset($_GET['id'])) exit("No ID provided");

$id = mysqli_real_escape_string($conn, $_GET['id']);

// Fetching Lab Sample and Hospital Details
$query = "SELECT ls.*, h.id as h_id, h.name as h_name, h.days as h_days, 
          la.appointment_date, la.appointment_time 
          FROM lab_samples ls 
          JOIN hospitals h ON ls.lab_name = h.name 
          LEFT JOIN lab_appointments la ON ls.id = la.lab_entry_id 
          WHERE ls.id = '$id'";

$res = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($res);

if(!$row) exit("Record not found");

// Remaining Price Logic
$rem_price = $row['cost'] - $row['paid_amount'];

// Formatting existing values
$current_date = ($row['appointment_date'] && $row['appointment_date'] != '0000-00-00') ? $row['appointment_date'] : '';
$current_time = ($row['appointment_time'] && $row['appointment_time'] != 'N/A') ? date('H:i', strtotime($row['appointment_time'])) : '';
?>

<div class="modal-header border-0 pb-0">
    <h6 class="fw-bold mb-0">Schedule Lab Appointment</h6>
    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">
    <form id="appForm">
        <input type="hidden" name="lab_entry_id" id="m_lab_id" value="<?php echo $row['id']; ?>">
        <input type="hidden" name="h_id" id="m_h_id" value="<?php echo $row['h_id']; ?>">
        <input type="hidden" name="p_name" value="<?php echo $row['patient_name']; ?>">
        <input type="hidden" name="p_phone" value="<?php echo $row['patient_phone']; ?>">
        <input type="hidden" name="rem_price" value="<?php echo $rem_price; ?>">
        <input type="hidden" name="fix_appointment" value="1">

        <div class="mb-3">
            <label class="form-label">Hospital</label>
            <input type="text" class="form-control bg-light" value="<?php echo $row['h_name']; ?>" readonly>
        </div>

        <div class="row g-2 mb-3">
            <div class="col-6">
                <label class="form-label">Patient</label>
                <input type="text" class="form-control bg-light" value="<?php echo $row['patient_name']; ?>" readonly>
            </div>
            <div class="col-6">
                <label class="form-label">Phone</label>
                <input type="text" class="form-control bg-light" value="<?php echo $row['patient_phone']; ?>" readonly>
            </div>
        </div>

        <div class="row g-2 mb-3">
            <div class="col-6">
                <label class="form-label text-primary fw-bold">Select Date</label>
                <input type="text" name="a_date" id="m_date" 
                       class="form-control bg-white" 
                       placeholder="Choose Date" 
                       value="<?php echo $current_date; ?>" required>
            </div>
            <div class="col-6">
                <label class="form-label text-primary fw-bold">Select Slot</label>
                <select name="a_time" id="m_time" class="form-select" required>
                    <option value="">Select Date First</option>
                </select>
            </div>
        </div>

        <button type="submit" class="btn btn-primary w-100 py-2 fw-bold shadow-sm">
            <i class="bi bi-calendar-check me-1"></i> CONFIRM APPOINTMENT
        </button>
    </form>
</div>

<script>
$(document).ready(function() {
    // 1. Hospital ke days enable karne ke liye helper
    function getDaysNumeric(daysStr) {
        if(!daysStr || daysStr.trim() === "") return [0,1,2,3,4,5,6];
        const dayMap = { 'sun':0,'mon':1,'tue':2,'wed':3,'thu':4,'fri':5,'sat':6 };
        return daysStr.split(',').map(d => dayMap[d.trim().toLowerCase().substring(0,3)]).filter(n => n !== undefined);
    }

    const allowedDays = getDaysNumeric("<?php echo $row['h_days']; ?>");

    // 2. Initialize Flatpickr
    const picker = flatpickr("#m_date", {
        dateFormat: "Y-m-d",
        minDate: "today",
        enable: [
            function(date) { return allowedDays.includes(date.getDay()); }
        ],
        onChange: function(selectedDates, dateStr) {
            loadSlots(dateStr);
        }
    });

    // 3. Load Slots Function
    function loadSlots(dateVal) {
        const hId = $('#m_h_id').val();
        const lId = $('#m_lab_id').val(); // Crucial for exclusion
        const selectedTime = "<?php echo $current_time; ?>";

        $('#m_time').html('<option value="">Loading...</option>');

        $.get('get_slots.php', { 
            hosp_id: hId, 
            date: dateVal, 
            lab_id: lId,
            selected_time: selectedTime 
        }, function(res) {
            $('#m_time').html(res);
        });
    }

    // Agar date pehle se select hai (Edit mode), toh slots foran load karein
    if($("#m_date").val()) {
        loadSlots($("#m_date").val());
    }
});
</script>