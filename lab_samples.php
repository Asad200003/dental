<?php
session_start();
if(!isset($_SESSION['doctor_auth'])){ header("Location: login.php"); exit(); }
include('db.php');
if (!isset($conn) && isset($con)) { $conn = $con; }
date_default_timezone_set('Asia/Karachi');

// 1. HOSPITAL LOOKUP
$hospitals_lookup = [];
$h_fetch = mysqli_query($conn, "SELECT id, name, days FROM hospitals");
while($h_row = mysqli_fetch_assoc($h_fetch)) {
    $hospitals_lookup[$h_row['id']] = [
        'name' => $h_row['name'],
        'days' => $h_row['days']
    ];
}

// 2. ADD SAMPLE LOGIC
if(isset($_POST['add_sample'])) {
    $h_id = mysqli_real_escape_string($conn, $_POST['hosp_id']);
    $h_name = mysqli_real_escape_string($conn, $_POST['hosp_name_display']);
    $p_name = mysqli_real_escape_string($conn, $_POST['patient_name']);
    $p_phone = mysqli_real_escape_string($conn, $_POST['patient_phone']);
    $details = mysqli_real_escape_string($conn, $_POST['sample_details']);
    $units = $_POST['units']; $cost = $_POST['cost']; $paid = $_POST['paid_amount']; $s_date = $_POST['sent_date'];
    
    mysqli_query($conn, "INSERT INTO lab_samples (patient_name, patient_phone, lab_name, sample_details, units, cost, paid_amount, sent_date, status) 
                        VALUES ('$p_name', '$p_phone', '$h_name', '$details', '$units', '$cost', '$paid', '$s_date', 'Sent')");
    
    if(!empty($_POST['queue_id'])) {
        $qid = mysqli_real_escape_string($conn, $_POST['queue_id']);
        mysqli_query($conn, "UPDATE lab_queue SET request_status = 'Processed' WHERE id = '$qid'");
    }
    header("Location: lab_samples.php?msg=added"); exit();
}

// 3. FIX APPOINTMENT & MOVE TO DASHBOARD
// 3. FIX APPOINTMENT & MOVE TO DASHBOARD (Only Lab Tables)
if(isset($_POST['fix_appointment'])) {
    $lab_id = mysqli_real_escape_string($conn, $_POST['lab_entry_id']);
    $h_id = mysqli_real_escape_string($conn, $_POST['h_id']);
    $p_name = mysqli_real_escape_string($conn, $_POST['p_name']);
    $p_phone = mysqli_real_escape_string($conn, $_POST['p_phone']);
    $a_date = mysqli_real_escape_string($conn, $_POST['a_date']);
    $a_time = mysqli_real_escape_string($conn, $_POST['a_time']);
    $price = mysqli_real_escape_string($conn, $_POST['rem_price']);

    // Check karein ke kya is Lab ID ka appointment pehle se bana hua hai?
    $check_query = mysqli_query($conn, "SELECT id FROM lab_appointments WHERE lab_entry_id = '$lab_id' LIMIT 1");
    $existing_app = mysqli_fetch_assoc($check_query);

    if ($existing_app) {
        // --- UPDATE MODE ---
        // Sirf lab_appointments ko update karein
        $update_lab = "UPDATE lab_appointments SET 
                       appointment_date = '$a_date', 
                       appointment_time = '$a_time', 
                       hospital_id = '$h_id',
                       price = '$price'
                       WHERE lab_entry_id = '$lab_id'";
        
        if(mysqli_query($conn, $update_lab)) {
            echo "success";
        } else {
            echo "Error: " . mysqli_error($conn);
        }

    } else {
        // --- INSERT MODE ---
        // 1. lab_appointments mein entry dalein
        $q_lab = "INSERT INTO lab_appointments (lab_entry_id, patient_name, phone_number, appointment_date, appointment_time, hospital_id, price, status) 
                  VALUES ('$lab_id', '$p_name', '$p_phone', '$a_date', '$a_time', '$h_id', '$price', 'Confirmed')";
        
        if(mysqli_query($conn, $q_lab)) {
            // 2. lab_samples ka status update karein
            mysqli_query($conn, "UPDATE lab_samples SET status='Appointed' WHERE id='$lab_id'");
            echo "success";
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
    exit();
}

if(isset($_POST['complete_case'])) {
    $id = $_POST['c_id']; $t = $_POST['c_total']; $p = $_POST['c_paid'];
    if(($t - $p) > 0) { echo "Error: Payment Pending"; exit(); }
    mysqli_query($conn, "UPDATE lab_samples SET status='Completed', cost='$t', paid_amount='$p' WHERE id='$id'");
    header("Location: lab_samples.php"); exit();
}

if(isset($_GET['update_status'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    $new_st = mysqli_real_escape_string($conn, $_GET['update_status']);
    mysqli_query($conn, "UPDATE lab_samples SET status='$new_st' WHERE id='$id'");
    header("Location: lab_samples.php"); exit();
}

if(isset($_GET['delete_id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['delete_id']);
    
    // 1. Phone number nikaalna zaroori hai takay main appointments se delete kar saken
    $p_res = mysqli_query($conn, "SELECT patient_phone FROM lab_samples WHERE id='$id'");
    $p_data = mysqli_fetch_assoc($p_res);
    
    if($p_data) {
        $phone = $p_data['patient_phone'];

        // 2. Main Appointments table se 'Lab' source wali entry delete karein
        mysqli_query($conn, "DELETE FROM appointments WHERE phone_number = '$phone' AND source = 'Lab'");

        // 3. Lab Appointments (Slot booking) se delete karein
        mysqli_query($conn, "DELETE FROM lab_appointments WHERE lab_entry_id = '$id'");

        // 4. Lab Samples (Main record) se delete karein
        mysqli_query($conn, "DELETE FROM lab_samples WHERE id = '$id'");
    }
    
    header("Location: lab_samples.php?msg=deleted"); 
    exit();
}

// REPLACE THIS IN YOUR PHP SECTION
// --- AJAX WORK TYPES LOGIC ---
if(isset($_POST['add_type'])) {
    $name = mysqli_real_escape_string($conn, $_POST['type_name']);
    if(!empty($name)){
        mysqli_query($conn, "INSERT INTO lab_types (sample_name) VALUES ('$name')");
        echo mysqli_insert_id($conn); // Return ID for AJAX
    }
    exit(); 
}

if(isset($_GET['delete_type_ajax'])) {
    $id = mysqli_real_escape_string($conn, $_GET['delete_type_ajax']);
    if(mysqli_query($conn, "DELETE FROM lab_types WHERE id='$id'")) {
        echo "success";
    }
    exit();
}
if(isset($_GET['del_type'])) {
    $id = $_GET['del_type'];
    mysqli_query($conn, "DELETE FROM lab_types WHERE id='$id'");
    header("Location: lab_samples.php"); exit();
}

// DASHBOARD QUEUE DELETE LOGIC (AJAX)
if(isset($_GET['delete_queue_id'])) {
    $qid = mysqli_real_escape_string($conn, $_GET['delete_queue_id']);
    if(mysqli_query($conn, "DELETE FROM lab_queue WHERE id = '$qid'")) {
        echo "success";
    }
    exit(); // Ye exit zaroori hai taake poora page reload na ho AJAX call mein
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <?php include('meta_icons.php'); ?>
    <title>Lab Tracking Pro</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <style>
        :root { --bg-light: #f1f5f9; --primary: #2563eb; }
        body { background-color: var(--bg-light); font-family: 'Inter', sans-serif; font-size: 13px; color: #1e293b; }
        .sidebar { width: 240px; position: fixed; left: 0; top: 0; height: 100vh; z-index: 1000; }
        .main-content { margin-left: 240px; padding: 24px; transition: 0.3s; }
        .card-box { background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); }
        .form-label { font-weight: 700; font-size: 11px; color: #64748b; text-transform: uppercase; margin-bottom: 8px; }
        .form-control, .form-select { border-radius: 8px; font-size: 13px; height: 40px; }
        .readonly-field { background-color: #f8fafc !important; font-weight: 600; color: #334155; }
        .badge-sent { background: #fef3c7; color: #92400e; padding: 4px 8px; border-radius: 6px; }
        .badge-received { background: #e0f2fe; color: #075985; padding: 4px 8px; border-radius: 6px; }
        .badge-appointed { background: #e0e7ff; color: #3730a3; padding: 4px 8px; border-radius: 6px; }
        .badge-completed { background: #dcfce7; color: #166534; padding: 4px 8px; border-radius: 6px; }
        @media (max-width: 768px) { 
    .sidebar { display: none !important; } 
    .main-content { 
        margin-left: 0 !important; 
        padding: 15px !important; 
        padding-bottom: 120px !important; /* Navigation bar fix */
    } 

    /* Button Layout for Mobile */
    .d-flex.justify-content-between.align-items-center.mb-4 {
        display: flex !important;
        flex-direction: row !important;
        justify-content: space-between !important;
        align-items: center !important;
        gap: 10px;
    }

    /* Keep button style original but compact */
    .d-flex.justify-content-between.align-items-center.mb-4 button {
        width: auto !important;
        font-size: 11px !important;
        padding: 6px 12px !important;
        white-space: nowrap;
    }

    .table-responsive {
        overflow-x: auto !important;
        -webkit-overflow-scrolling: touch;
    }
}
    </style>
</head>
<body>

<div class="sidebar no-print"><?php include('sidebar.php'); ?></div>

<div class="main-content">
    <?php if(isset($_GET['msg'])): ?>
        <div class="alert alert-<?php echo ($_GET['msg'] == 'deleted') ? 'danger' : 'success'; ?> alert-dismissible fade show shadow-sm mb-4 border-0" role="alert" style="border-radius: 12px;">
            <i class="bi <?php echo ($_GET['msg'] == 'deleted') ? 'bi-trash3-fill' : 'bi-check-circle-fill'; ?> me-2"></i>
            <strong><?php echo ($_GET['msg'] == 'deleted') ? 'Deleted!' : 'Success!'; ?></strong> 
            <?php echo ($_GET['msg'] == 'deleted') ? 'Record has been removed.' : 'Lab sample added successfully.'; ?>
            <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold text-dark m-0">Lab Tracking System</h4>
    <button class="btn btn-primary btn-sm fw-bold shadow-sm px-3" data-bs-toggle="modal" data-bs-target="#typeModal">
        <i class="bi bi-gear-fill me-1"></i> Work Types
    </button>
</div>

    <?php
    $queue_res = mysqli_query($conn, "SELECT * FROM lab_queue WHERE request_status = 'Pending' ORDER BY id DESC");
    if(mysqli_num_rows($queue_res) > 0):
    ?>
    <div id="main_queue_box" class="alert alert-warning alert-dismissible fade show card-box p-3 mb-4 border-warning shadow-sm" role="alert" style="background: #fffbeb; border: 1px solid #ffeeba; color: #856404; border-radius: 12px;">
        <button type="button" class="btn-close shadow-none" onclick="deleteAllQueueData()" aria-label="Close" style="top: 15px; right: 15px;"></button>
        
        <h6 class="fw-bold mb-3"><i class="bi bi-clock-history"></i> Dashboard Requests</h6>
        <div class="table-responsive">
            <table class="table table-sm align-middle mb-0">
                <thead><tr class="text-muted small"><th>PATIENT</th><th>HOSPITAL</th><th>ACTION</th></tr></thead>
                <tbody id="queue_table_body">
                    <?php while($q_row = mysqli_fetch_assoc($queue_res)): 
                        $h_name = $hospitals_lookup[$q_row['hospital_id']]['name'] ?? 'Unknown';
                    ?>
                    <tr class="queue-row" data-id="<?php echo $q_row['id']; ?>">
                        <td><strong><?php echo $q_row['patient_name']; ?></strong><br><small><?php echo $q_row['phone_number']; ?></small></td>
                        <td><?php echo $h_name; ?></td>
                        <td><button class="btn btn-warning btn-sm fw-bold px-3 shadow-sm" onclick="fillFromQueue('<?php echo $q_row['patient_name']; ?>', '<?php echo $q_row['phone_number']; ?>', '<?php echo $q_row['hospital_id']; ?>', '<?php echo $h_name; ?>', '<?php echo $q_row['id']; ?>')">Process</button></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php endif; ?>

    <div class="card-box p-4 mb-4">
        <form method="POST" class="row g-3">
            <input type="hidden" name="queue_id" id="q_id_hidden">
            <input type="hidden" name="hosp_id" id="hosp_id_hidden">
            
            <div class="col-md-3">
                <label class="form-label">Hospital</label>
                <input type="text" name="hosp_name_display" id="hosp_name_display" class="form-control readonly-field" readonly placeholder="Auto-filled">
            </div>
            <div class="col-md-3">
                <label class="form-label">Patient Name</label>
                <input type="text" name="patient_name" id="pt_name" class="form-control readonly-field" readonly placeholder="Auto-filled">
            </div>
            <div class="col-md-3">
                <label class="form-label">Phone</label>
                <input type="text" name="patient_phone" id="pt_phone" class="form-control readonly-field" readonly placeholder="Auto-filled">
            </div>
            <div class="col-md-3">
                <label class="form-label">Work Type</label>
                <select name="sample_details" class="form-select shadow-none" required>
                    <option value="">-- Select --</option>
                    <?php $st_res = mysqli_query($conn, "SELECT * FROM lab_types ORDER BY sample_name ASC");
                    while($st = mysqli_fetch_assoc($st_res)) echo "<option value='{$st['sample_name']}'>{$st['sample_name']}</option>"; ?>
                </select>
            </div>
            <div class="col-md-2 col-6">
                <label class="form-label">Units</label>
                <input type="number" name="units" class="form-control shadow-none" value="1">
            </div>
            <div class="col-md-2 col-6">
                <label class="form-label">Total (Rs)</label>
                <input type="number" name="cost" id="total_input" class="form-control shadow-none" value="0" oninput="calcRemaining()">
            </div>
            <div class="col-md-2 col-6">
                <label class="form-label">Paid (Rs)</label>
                <input type="number" name="paid_amount" id="paid_input" class="form-control shadow-none" value="0" oninput="calcRemaining()">
            </div>
            <div class="col-md-2 col-6">
                <label class="form-label">Remaining</label>
                <input type="number" id="rem_input" class="form-control bg-light shadow-none" value="0" readonly>
            </div>
            <div class="col-md-2">
                <label class="form-label">Sent Date</label>
                <input type="date" name="sent_date" class="form-control shadow-none" value="<?php echo date('Y-m-d'); ?>" required>
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" name="add_sample" id="submit_btn" class="btn btn-dark w-100 fw-bold" disabled>SEND SAMPLE</button>
            </div>
        </form>
    </div>

    <div class="card-box">
    <div class="table-responsive" style="border-radius: 12px;">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light small fw-bold text-muted">
                    <tr>
                        <th class="ps-4 py-3">PATIENT & HOSPITAL</th>
                        <th class="py-3">WORK DETAILS</th>
                        <th class="py-3">SENT DATE</th> 
                        <th class="py-3">BILLING</th>
                        <th class="py-3">STATUS</th>
                        <th class="text-center py-3">MANAGE</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $hospitals_id_lookup = [];
                    foreach($hospitals_lookup as $id => $info) { $hospitals_id_lookup[trim($info['name'])] = ['id' => $id, 'days' => $info['days']]; }

                    // UPDATED QUERY: Hide Appointed and Completed to clear the list
                    $res = mysqli_query($conn, "SELECT ls.*, la.appointment_date, la.appointment_time 
                                                FROM lab_samples ls 
                                                LEFT JOIN lab_appointments la ON ls.id = la.lab_entry_id 
                                                WHERE ls.status NOT IN ('Appointed', 'Completed')
                                                ORDER BY ls.id DESC");

                    if(mysqli_num_rows($res) == 0) echo "<tr><td colspan='6' class='text-center py-4 text-muted'>No pending lab samples.</td></tr>";

                    while($row = mysqli_fetch_assoc($res)) {
                        $st = $row['status'];
                        $rem = $row['cost'] - $row['paid_amount'];
                        $lab_key = trim($row['lab_name']);
                        $h_info = $hospitals_id_lookup[$lab_key] ?? ['id' => 0, 'days' => 'Mon, Tue, Wed, Thu, Fri, Sat, Sun'];
                        $formatted_time_12 = ($row['appointment_time'] && $row['appointment_time'] != 'N/A') ? date("h:i A", strtotime($row['appointment_time'])) : 'N/A';
                        $formatted_date_view = ($row['appointment_date']) ? date('d-M-Y', strtotime($row['appointment_date'])) : 'N/A';
                    ?>
                    <tr>
                        <td class="ps-4">
                            <div class="fw-bold"><?php echo $row['patient_name']; ?></div>
                            <div class="small text-muted"><?php echo $row['lab_name']; ?></div>
                        </td>
                        <td>
                            <div class="fw-bold text-primary"><?php echo $row['sample_details']; ?> (<?php echo $row['units']; ?>)</div>
                        </td>
                        <td><?php echo date('d M, Y', strtotime($row['sent_date'])); ?></td> 
                        <td>
                            <div class="small fw-bold <?php echo ($rem > 0) ? 'text-danger' : 'text-success'; ?>">Rem: <?php echo number_format($rem, 0); ?></div>
                        </td>
                        <td><span class="badge-<?php echo strtolower($st); ?> small fw-bold"><?php echo $st; ?></span></td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-1">
                                <?php if($st == 'Sent'): ?>
                                    <a href="lab_samples.php?id=<?php echo $row['id']; ?>&update_status=Received" class="btn btn-light btn-sm text-info border shadow-sm"><i class="bi bi-box-arrow-in-down"></i></a>
                                <?php elseif($st == 'Received'): ?>
                                    <button class="btn btn-light btn-sm text-primary border shadow-sm appoint-btn" 
                                        data-id="<?php echo $row['id']; ?>" data-hid="<?php echo $h_info['id']; ?>"
                                        data-hname="<?php echo $row['lab_name']; ?>" data-pname="<?php echo $row['patient_name']; ?>"
                                        data-pphone="<?php echo $row['patient_phone']; ?>" data-rem="<?php echo $rem; ?>"
                                        data-days="<?php echo $h_info['days']; ?>">
                                        <i class="bi bi-calendar-plus"></i>
                                    </button>
                                <?php endif; ?>
                                <a href="lab_samples.php?delete_id=<?php echo $row['id']; ?>" class="btn btn-light btn-sm text-danger border shadow-sm" onclick="return confirm('Delete record?')"><i class="bi bi-trash3"></i></a>
                            </div>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="d-md-none no-print"><?php include('mobile_nav.php'); ?></div>

<div class="modal fade" id="appModal" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><div class="modal-content border-0 shadow-lg" style="border-radius:15px;"><div class="modal-header"><h6 class="fw-bold mb-0">Schedule Lab Appointment</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div><div class="modal-body"><form id="appForm"><input type="hidden" name="lab_entry_id" id="m_lab_id"><input type="hidden" name="h_id" id="m_h_id"><input type="hidden" name="p_name" id="m_p_name_hidden"><input type="hidden" name="p_phone" id="m_p_phone_hidden"><input type="hidden" name="rem_price" id="m_rem"><input type="hidden" name="fix_appointment" value="1"><div class="mb-3"><label class="form-label">Hospital</label><input type="text" id="m_h_name" class="form-control bg-light" readonly></div><div class="row g-2 mb-3"><div class="col-6"><label class="form-label">Patient</label><input type="text" id="m_p_name_display" class="form-control bg-light" readonly></div><div class="col-6"><label class="form-label">Phone</label><input type="text" id="m_p_phone_display" class="form-control bg-light" readonly></div></div><div class="row g-2 mb-3"><div class="col-6"><label class="form-label text-primary">Select Date</label><input type="text" name="a_date" id="m_date" class="form-control" placeholder="Choose Date" required></div><div class="col-6"><label class="form-label text-primary">Select Slot</label><select name="a_time" id="m_time" class="form-select" required><option value="">Select Date First</option></select></div></div><button type="submit" class="btn btn-primary w-100 py-2 fw-bold shadow-sm">CONFIRM & MOVE TO DASHBOARD</button></form></div></div></div></div>

<div class="modal fade" id="typeModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header py-2">
                <h6 class="fw-bold mb-0">Manage Work Types</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="ajaxTypeForm" class="mb-3">
                    <div class="input-group">
                        <input type="text" id="new_type_name" class="form-control form-control-sm" placeholder="New Type..." required>
                        <button type="submit" class="btn btn-primary btn-sm">Add</button>
                    </div>
                </form>
                <div style="max-height: 200px; overflow-y: auto;">
                    <ul class="list-group list-group-flush small" id="dynamic_type_list">
                        <?php 
                        $lt_res = mysqli_query($conn, "SELECT * FROM lab_types ORDER BY sample_name ASC"); 
                        while($lt = mysqli_fetch_assoc($lt_res)) { 
                            echo "<li class='list-group-item d-flex justify-content-between align-items-center px-1' id='type_row_{$lt['id']}'>
                                    {$lt['sample_name']}
                                    <a href='javascript:void(0)' onclick='deleteTypeAJAX({$lt['id']})' class='text-danger'><i class='bi bi-x-circle'></i></a>
                                  </li>"; 
                        } ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

<script>
let modalPicker;

function fillFromQueue(name, phone, h_id, h_name, q_id) {
    $('#pt_name').val(name);
    $('#pt_phone').val(phone);
    $('#hosp_id_hidden').val(h_id);
    $('#hosp_name_display').val(h_name);
    $('#q_id_hidden').val(q_id);
    $('#submit_btn').removeAttr('disabled').removeClass('btn-dark').addClass('btn-primary');
    window.scrollTo({ top: 150, behavior: 'smooth' });
}

function parseDays(daysStr) {
    if(!daysStr || daysStr.trim() === "") return [0,1,2,3,4,5,6];
    const map = { 'sun':0,'mon':1,'tue':2,'wed':3,'thu':4,'fri':5,'sat':6 };
    let numericDays = daysStr.split(',').map(d => map[d.trim().toLowerCase().substring(0,3)]).filter(n => n !== undefined);
    return numericDays.length > 0 ? numericDays : [0,1,2,3,4,5,6];
}

$(document).ready(function() {
    modalPicker = flatpickr("#m_date", { 
        dateFormat: "Y-m-d", 
        minDate: "today", 
        onChange: function(selectedDates, dateStr) { 
            if(dateStr) { fetchSlots(dateStr); } 
            else { $('#m_time').html('<option value="">Select Date First</option>'); }
        } 
    });

    $(document).on('click', '.appoint-btn', function() {
        let btn = $(this);
        $('#m_lab_id').val(btn.data('id'));
        $('#m_h_id').val(btn.data('hid'));
        $('#m_h_name').val(btn.data('hname'));
        $('#m_p_name_display, #m_p_name_hidden').val(btn.data('pname'));
        $('#m_p_phone_display, #m_p_phone_hidden').val(btn.data('pphone'));
        $('#m_rem').val(btn.data('rem'));
        let allowed = parseDays(String(btn.attr('data-days')));
        modalPicker.set("enable", [d => allowed.includes(d.getDay())]);
        modalPicker.clear();
        $('#m_time').html('<option value="">Select Date First</option>');
        $('#appModal').modal('show');
    });

    $('#appForm').on('submit', function(e) {
        e.preventDefault();
        $.post('lab_samples.php', $(this).serialize(), function(res) {
            if(res.trim() === 'success') {
                location.reload();
            } else {
                alert(res);
            }
        });
    });
});

function fetchSlots(date) {
    let hId = $('#m_h_id').val();
    $('#m_time').html('<option value="">Loading...</option>');
    $.get('get_slots.php', { hosp_id: hId, date: date }, function(res) { $('#m_time').html(res); });
}

function calcRemaining() { 
    let t = Math.round(parseFloat($('#total_input').val())) || 0; 
    let p = Math.round(parseFloat($('#paid_input').val())) || 0; 
    $('#rem_input').val(t - p); 
}

function deleteAllQueueData() {
    if(confirm("Are you sure? This will remove the requests.")) {
        // Table se saari IDs nikaal kar delete karein
        $('.queue-row').each(function() {
            let qid = $(this).data('id');
            $.get('lab_samples.php', { delete_queue_id: qid });
        });

        // UI ko remove kar dein
        $('#main_queue_box').fadeOut(300, function() {
            $(this).remove();
        });
    }
}
// ADD THIS INSIDE YOUR SCRIPT TAG
// REPLACE THIS IN YOUR SCRIPT SECTION
// Add New Work Type via AJAX
$('#ajaxTypeForm').on('submit', function(e) {
    e.preventDefault();
    let typeName = $('#new_type_name').val();
    
    $.post('lab_samples.php', { add_type: 1, type_name: typeName }, function(newID) {
        if(newID) {
            $('#dynamic_type_list').prepend(`
                <li class='list-group-item d-flex justify-content-between align-items-center px-1' id='type_row_${newID}'>
                    ${typeName}
                    <a href='javascript:void(0)' onclick='deleteTypeAJAX(${newID})' class='text-danger'><i class='bi bi-x-circle'></i></a>
                </li>
            `);
            // Add to dropdown also
            $('select[name="sample_details"]').append(`<option value="${typeName}">${typeName}</option>`);
            $('#new_type_name').val('').focus();
        }
    });
});

// Delete Work Type via AJAX
function deleteTypeAJAX(id) {
    if(confirm('Are you sure you want to delete this type?')) {
        $.get('lab_samples.php', { delete_type_ajax: id }, function(res) {
            if(res.trim() === 'success') {
                $(`#type_row_${id}`).fadeOut(300, function() { $(this).remove(); });
            } else {
                alert('Error deleting item');
            }
        });
    }
}


</script>
</body>
</html>