<?php
session_start();
if(!isset($_SESSION['doctor_auth'])){ header("Location: login.php"); exit(); }
include('db.php');
if (!isset($conn) && isset($con)) { $conn = $con; }

if(isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    $query = "SELECT * FROM appointments WHERE id = '$id'";
    $res = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($res);

    if($row) {
        
        $saved_time = date('H:i', strtotime($row['appointment_time']));
        $h_id = $row['hospital_id'];
        $a_date = $row['appointment_date'];
?>
    <div class="modal-header border-0 pb-0 pt-2 px-3">
        <h6 class="fw-bold text-dark mb-0">Edit Appointment</h6>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" style="font-size: 0.8rem;"></button>
    </div>
    
    <form id="editAppForm" class="px-3 pt-2 pb-5 pb-md-2">
        <input type="hidden" name="id" id="edit_app_id" value="<?php echo $row['id']; ?>">
        
        <div class="mb-1">
            <label class="form-label mb-0 fw-bold text-muted text-uppercase" style="font-size: 9px;">Hospital Location</label>
            <select name="hosp_id" class="form-select form-select-sm shadow-sm" id="edit_h_selector" required>
                <?php 
                $h_list = mysqli_query($conn, "SELECT id, name, days FROM hospitals WHERE status = 'active' ORDER BY name ASC");
                while($h = mysqli_fetch_assoc($h_list)) {
                    $sel = ($h['id'] == $h_id) ? 'selected' : '';
                    echo "<option value='".$h['id']."' data-days='".$h['days']."' $sel>".$h['name']."</option>";
                }
                ?>
            </select>
        </div>

        <div class="row g-2 mb-1">
            <div class="col-6">
                <label class="form-label mb-0 fw-bold text-muted text-uppercase" style="font-size: 9px;">Date</label>
                <input type="hidden" id="initial_date" value="<?php echo $a_date; ?>">
                <input type="text" name="a_date" id="edit_a_date" class="form-control form-control-sm shadow-sm bg-white" value="<?php echo $a_date; ?>" required readonly>
            </div>
            <div class="col-6">
                <label class="form-label mb-0 fw-bold text-muted text-uppercase" style="font-size: 9px;">Time Slot</label>
                <select name="a_time" id="edit_t_selector" class="form-select form-select-sm shadow-sm" required></select>
            </div>
        </div>

        <div class="mb-1">
            <label class="form-label mb-0 fw-bold text-muted text-uppercase" style="font-size: 9px;">Patient Name</label>
            <input type="text" name="p_name" class="form-control form-control-sm shadow-sm" value="<?php echo htmlspecialchars($row['patient_name']); ?>" required>
        </div>
        <div class="row g-2 mb-1">
            <div class="col-6">
                <label class="form-label mb-0 fw-bold text-muted text-uppercase" style="font-size: 9px;">Age</label>
                <input type="number" name="p_age" class="form-control form-control-sm shadow-sm" value="<?php echo $row['age']; ?>" required>
            </div>
            <div class="col-6">
                <label class="form-label mb-0 fw-bold text-muted text-uppercase" style="font-size: 9px;">Gender</label>
                <select name="p_gender" class="form-select form-select-sm shadow-sm" required>
                    <option value="Male" <?php if($row['gender'] == 'Male') echo 'selected'; ?>>Male</option>
                    <option value="Female" <?php if($row['gender'] == 'Female') echo 'selected'; ?>>Female</option>
                </select>
            </div>
        </div>
        <div class="mb-1">
            <label class="form-label mb-0 fw-bold text-muted text-uppercase" style="font-size: 9px;">WhatsApp Number</label>
            <input type="text" name="p_phone" id="edit_p_phone" class="form-control form-control-sm shadow-sm" value="<?php echo $row['phone_number']; ?>" maxlength="11" required>
        </div>
        <div class="mb-1">
            <label class="form-label mb-0 fw-bold text-muted text-uppercase" style="font-size: 9px;">Procedure</label>
            <select name="procedure" class="form-select form-select-sm shadow-sm">
                <?php
                $proc_res = mysqli_query($conn, "SELECT * FROM procedures ORDER BY procedure_name ASC");
                while($proc = mysqli_fetch_assoc($proc_res)) {
                    $selected = ($row['procedure_name'] == $proc['procedure_name']) ? 'selected' : '';
                    echo '<option value="'.$proc['procedure_name'].'" '.$selected.'>'.$proc['procedure_name'].'</option>';
                }
                ?>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label mb-0 fw-bold text-muted text-uppercase" style="font-size: 9px;">Price (Rs.)</label>
            <input type="text" name="price" id="edit_p_price" class="form-control form-control-sm shadow-sm" value="<?php echo $row['price']; ?>" required>
        </div>

        <div class="d-grid">
            <button type="button" id="finalUpdateBtn" class="btn btn-primary py-1 fw-bold">Save Changes</button>
        </div>
    </form>

    <script>
var editFP;


function runSlotFetch(pre = '') {
    let h = $('#edit_h_selector').val();
    let d = $('#edit_a_date').val();
    let id = $('#edit_app_id').val();
    if(!h || !d) return;
    
    
    $.get('get_slots.php', { 
        hosp_id: h, 
        date: d, 
        exclude_id: id, 
        selected_time: pre 
    }, function(res) {
        $('#edit_t_selector').html(res);
        
        if(pre) {
            $('#edit_t_selector').val(pre);
        }
    });
}

function applyLock() {
    let daysStr = $('#edit_h_selector option:selected').attr('data-days') || "";
    let dayMap = { 'sun':0,'mon':1,'tue':2,'wed':3,'thu':4,'fri':5,'sat':6,'sunday':0,'monday':1,'tuesday':2,'wednesday':3,'thursday':4,'friday':5,'saturday':6 };
    let allowed = daysStr.toLowerCase().split(',').map(d => dayMap[d.trim()]);

    if(editFP) { editFP.destroy(); }
    
    editFP = flatpickr("#edit_a_date", {
        dateFormat: "Y-m-d",
        minDate: "today",
        enable: [function(date) { return allowed.includes(date.getDay()); }],
        onChange: function(selectedDates, dateStr) { 
            $('#edit_t_selector').val(''); 
            runSlotFetch(); 
        }
    });
}

$(document).ready(function() {
    applyLock();
    
    runSlotFetch("<?php echo $saved_time; ?>");

    $('#edit_h_selector').on('change', function() {
        applyLock();
        editFP.clear();
        $('#edit_t_selector').html('<option value="">Select Date</option>');
    });

    $('#finalUpdateBtn').on('click', function() {
        let btn = $(this);
        let selectedSlot = $('#edit_t_selector').val();

        if(!selectedSlot) {
            alert("Please select a time slot.");
            return false;
        }

        btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span> Saving...');

        $.ajax({
            url: 'update_logic.php',
            type: 'POST',
            data: $('#editAppForm').serialize(),
            success: function(res) {
                if(res.trim() == "success") {
                   
                    let modalElement = document.getElementById('appModal');
                    let modalInstance = bootstrap.Modal.getInstance(modalElement);
                    modalInstance.hide();
                    
                    if(typeof filterData === "function") {
                        filterData();
                    }
                } else {
                    alert(res);
                    btn.prop('disabled', false).html('Save Changes');
                }
            }
        });
    });
});
</script>
<?php
    }
}
?>