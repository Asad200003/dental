<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
if(!isset($_SESSION['doctor_auth'])){ header("Location: login.php"); exit(); }
include('db.php');
date_default_timezone_set('Asia/Karachi');

$date = date('Y-m-d');
$all_hospitals = mysqli_query($conn, "SELECT id, name FROM hospitals WHERE status = 'active' ORDER BY name ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <?php include('meta_icons.php'); ?>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    
    <style>
        :root { --sidebar-bg: #0f172a; --bg-light: #f1f5f9; --primary: #2563eb; }
        body { background-color: var(--bg-light); font-family: 'Inter', sans-serif; font-size: 13px; color: #1e293b; }
        .sidebar { background: var(--sidebar-bg); color: #fff; min-height: 100vh; width: 240px; position: fixed; left: 0; top: 0; z-index: 1000; }
        .main-content { margin-left: 240px; padding: 24px; transition: 0.3s; }
        .nav-link { color: #94a3b8; font-weight: 500; padding: 12px 16px; border-radius: 8px; margin-bottom: 4px; transition: 0.3s; text-decoration: none; display: block; }
        .nav-link:hover, .nav-link.active { background: #1e293b; color: #fff; }
        .nav-link.active { background: var(--primary); }
        .stat-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 1.25rem; box-shadow: 0 1px 2px rgba(0,0,0,0.05); }
        .stat-label { font-size: 11px; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px; }
        .stat-value { font-size: 28px; font-weight: 800; color: #0f172a; }
        .table-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
        .table thead th { background: #f8fafc; font-size: 11px; font-weight: 700; text-transform: uppercase; color: #64748b; padding: 16px; border-bottom: 1px solid #e2e8f0; }
        .badge { font-weight: 700; font-size: 10px; padding: 5px 10px; border-radius: 6px; }
        .status-confirmed { background: #f0fdf4; color: #166534; border: 1px solid #bbf7d0; }
        .status-completed { background: #f0f9ff; color: #0369a1; border: 1px solid #bae6fd; }

        @media (max-width: 767px) {
            .sidebar, .desktop-only { display: none !important; }
            .main-content { margin-left: 0; padding: 0 0 80px 0; }
            /* Padding thori kam ki taake patient cards uper ayein */
            .mobile-header { background: #fff; padding: 12px 15px 5px 15px; border-bottom: 1px solid #eee; position: sticky; top:0; z-index:1000; }
            
            /* Stats horizontal scroll aur flex fix */
            #stats_area { 
                display: flex !important; 
                flex-wrap: nowrap !important; 
                overflow-x: auto !important; 
                gap: 10px; 
                padding: 10px 15px; 
                margin-bottom: 5px !important; 
                scrollbar-width: none; 
            }
            #stats_area::-webkit-scrollbar { display: none; }

            .mobile-stat-card { min-width: 100px; background: #fff; padding: 10px; border-radius: 12px; text-align: center; border: 1px solid #e2e8f0; flex-shrink: 0; }
            .appointment-card { background: #fff; border-radius: 15px; padding: 18px; margin: 0 15px 12px 15px; border: 1px solid #e2e8f0; position: relative; box-shadow: 0 2px 4px rgba(0,0,0,0.02); }
            .status-badge-m { position: absolute; top: 18px; right: 18px; font-size: 9px; padding: 4px 10px; border-radius: 6px; font-weight: 800; text-transform: uppercase; }
            .time-badge-m { background: #eef2ff; color: #4338ca; padding: 5px 12px; border-radius: 8px; font-weight: 800; font-size: 11px; display: inline-block; }
        }
    </style>
</head>
<body>

<div class="sidebar"><?php include('sidebar.php'); ?></div>

<div class="main-content">
    <div class="mobile-header d-md-none shadow-sm">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="fw-bold mb-0 text-primary">Dr. Mehmood Ur Rehman</h6>
            <button onclick="setToday()" class="btn btn-outline-primary btn-sm fw-bold px-3" style="border-radius: 20px;">Today</button>
        </div>
        <div class="row g-2 mb-2">
            <div class="col-7"><input type="text" id="m_search" class="form-control form-control-sm" placeholder="Search Patient..." onkeyup="filterData()"></div>
            <div class="col-5"><input type="date" id="m_date" value="<?php echo $date; ?>" class="form-control form-control-sm" onchange="filterData()"></div>
        </div>
        <div class="row g-2">
            <div class="col-6">
                <select id="m_hosp" class="form-select form-select-sm" onchange="filterData()">
                    <option value="">All Clinics</option>
                    <?php mysqli_data_seek($all_hospitals, 0); while($h = mysqli_fetch_assoc($all_hospitals)){ echo "<option value='{$h['id']}'>{$h['name']}</option>"; } ?>
                </select>
            </div>
            <div class="col-6">
                <select id="m_status" class="form-select form-select-sm" onchange="filterData()">
                    <option value="">All Status</option>
                    <option value="Confirmed">Confirmed</option>
                    <option value="Completed">Completed</option>
                </select>
            </div>
        </div>
    </div>

    <div class="desktop-only d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1 text-dark" style="font-weight:800;">Dashboard Overview</h4>
            <p class="text-muted small mb-0" id="desktop_date_text">Today: <?php echo date('d M, Y'); ?></p>
        </div>
        <button onclick="window.location.href='add_appointment.php'" class="btn btn-primary px-4 fw-bold shadow-sm" style="border-radius: 10px;">
            <i class="bi bi-plus-lg"></i> New Entry
        </button>
    </div>

    <div id="stats_area" class="d-flex overflow-auto g-3 mb-2 pb-2" style="scrollbar-width: none; -ms-overflow-style: none;"></div>
    <div class="desktop-only filter-wrapper shadow-sm mb-4" style="background: #fff; padding: 15px; border-radius: 12px;">
        <div class="row g-2 align-items-center">
            <div class="col-md-3 position-relative">
                <i class="bi bi-search" style="position: absolute; left: 15px; top: 12px; color: #94a3b8;"></i>
                <input type="text" id="d_search" class="form-control" style="padding-left: 40px;" placeholder="Patient or Phone..." onkeyup="filterData()">
            </div>
            <div class="col-md-3">
                <select id="d_hosp" class="form-select" onchange="filterData()">
                    <option value="">All Hospitals</option>
                    <?php mysqli_data_seek($all_hospitals, 0); while($h = mysqli_fetch_assoc($all_hospitals)){ echo "<option value='{$h['id']}'>{$h['name']}</option>"; } ?>
                </select>
            </div>
            <div class="col-md-2">
                <select id="d_status" class="form-select fw-bold" onchange="filterData()">
                    <option value="">All Status</option>
                    <option value="Confirmed">Confirmed</option>
                    <option value="Completed">Completed</option>
                </select>
            </div>
            <div class="col-md-4 d-flex gap-1">
                <input type="date" id="d_date" value="<?php echo $date; ?>" class="form-control" onchange="filterData()">
                <button onclick="setToday()" class="btn btn-outline-primary fw-bold px-3">Today</button>
            </div>
        </div>
    </div>

    <div id="data_area"></div>
</div>

<div class="d-md-none"><?php include('mobile_nav.php'); ?></div>

<div class="modal fade" id="appModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" id="modalContent" style="border-radius:15px;"></div>
    </div>
</div>

<div class="modal fade" id="waTemplateModal" tabindex="-1" style="z-index: 1060;">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow-lg" style="border-radius:15px;">
            <div class="modal-header border-0 pb-0">
                <h6 class="fw-bold mb-0">Select Message Template</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="templateList"></div>
        </div>
    </div>
</div>

<div class="modal fade" id="doneModal" tabindex="-1" style="z-index: 1070;">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow-lg" style="border-radius:15px;">
            <div class="modal-header border-0 pb-0">
                <h6 class="fw-bold mb-0">Complete Lab Process</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="labDoneForm">
                    <input type="hidden" name="done_id" id="pop_id">
                    <div class="mb-2">
                        <label class="small fw-bold">Total Cost</label>
                        <input type="number" id="pop_t" class="form-control form-control-sm bg-light" readonly>
                    </div>
                    <div class="mb-2">
                        <label class="small fw-bold">Paid Amount</label>
                        <input type="number" name="new_paid" id="pop_p" class="form-control form-control-sm" oninput="popCalc()" required>
                    </div>
                    <div class="mb-3">
                        <label class="small fw-bold">Remaining</label>
                        <input type="number" id="pop_r" class="form-control form-control-sm bg-light" readonly>
                    </div>
                    <button type="submit" id="complete_btn" class="btn btn-success w-100 fw-bold shadow-sm" style="border-radius:10px;">MARK COMPLETED</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

<script>
    $(document).ready(function() { filterData(); });

    const appModal = new bootstrap.Modal(document.getElementById('appModal'));
    const waModal = new bootstrap.Modal(document.getElementById('waTemplateModal'));
    const doneModal = new bootstrap.Modal(document.getElementById('doneModal'));
function formatTo12Hour(time) {
    if(!time) return "--:--";
    let [hours, minutes] = time.split(':');
    let ampm = hours >= 12 ? 'PM' : 'AM';
    hours = hours % 12;
    hours = hours ? hours : 12; // 0 ko 12 bana do
    return hours + ':' + minutes + ' ' + ampm;
}
    function filterData() {
        let isMobile = window.innerWidth < 768;
        let search = isMobile ? $('#m_search').val() : $('#d_search').val();
        let date = isMobile ? $('#m_date').val() : $('#d_date').val();
        let hosp = isMobile ? $('#m_hosp').val() : $('#d_hosp').val();
        let status = isMobile ? $('#m_status').val() : $('#d_status').val();

        $.get('fetch_data.php', { search: search, date_f: date, hosp: hosp, status_f: status, mobile: isMobile }, function(res) {
            let data = JSON.parse(res);
            $('#stats_area').html(data.stats);
            if(!isMobile) $('#desktop_date_text').text('Date: ' + date);
            $('#data_area').html(data.data);
        });
    }

    function setToday() {
        let today = "<?php echo date('Y-m-d'); ?>"; 
        $('#m_date, #d_date').val(today);
        filterData();
    }

    function markComplete(id) {
        if(confirm('Appointment complete?')) {
            $.post('update_status.php', { id: id, status: 'Completed' }, function() { filterData(); });
        }
    }

    function deleteDirect(id) {
        if(confirm('Are you sure?')) {
            $.post('delete_appointment.php', { id: id }, function() { filterData(); });
        }
    }

    function openEditModal(id) { 
        $.get('get_edit_form.php?id=' + id, function(data) { 
            $('#modalContent').html(data); appModal.show(); 
        }); 
    }

    function viewDetails(id, type = 'normal') {
    let url = (type === 'lab') ? 'get_lab_details.php?id=' + id : 'get_view_details.php?id=' + id;
    
    $.get(url, function(data) {
        $('#modalContent').html(data);
        appModal.show();
    });
}

    // --- Lab Specific Handlers ---
    $(document).on('click', '.appoint-btn', function(e) {
        e.preventDefault();
        const labId = $(this).attr('data-id');
        $('#modalContent').html('<div class="p-5 text-center"><div class="spinner-border text-primary"></div></div>');
        appModal.show();
        $.get('get_lab_appoint_form.php', { id: labId }, function(data) { $('#modalContent').html(data); });
    });

    $(document).on('submit', '#appForm', function(e) {
        e.preventDefault();
        const $form = $(this);
        let targetFile = $form.find('input[name="lab_entry_id"]').length > 0 ? 'lab_samples.php' : 'update_appointment.php';
        $.post(targetFile, $form.serialize(), function(res) {
            if(res.trim() === 'success') { appModal.hide(); filterData(); } else { alert(res); }
        });
    });

    function handleDoneClick(total, paid, rem, id) {
        if (parseInt(rem) <= 0) {
            $.post('fetch_data.php', { done_id: id, new_paid: paid, action: 'done_lab_sample' }, function(res) {
                if(res.trim() === 'success') filterData(); else alert(res);
            });
        } else {
            $('#pop_id').val(id); $('#pop_t').val(Math.round(total)); $('#pop_p').val(Math.round(paid)); $('#pop_r').val(Math.round(rem));
            popCalc(); doneModal.show();
        }
    }

    function popCalc() { 
        let t = parseInt($('#pop_t').val()) || 0, p = parseInt($('#pop_p').val()) || 0; 
        let rem = t - p; $('#pop_r').val(rem); 
        if(rem != 0) { $('#complete_btn').attr('disabled', true).addClass('btn-secondary').removeClass('btn-success').text('PAYMENT PENDING'); } 
        else { $('#complete_btn').attr('disabled', false).addClass('btn-success').removeClass('btn-secondary').text('MARK AS COMPLETED'); }
    }

    $(document).on('submit', '#labDoneForm', function(e) {
        e.preventDefault();
        $.post('fetch_data.php', $(this).serialize() + '&action=done_lab_sample', function(res) {
            if(res.trim() === 'success') { doneModal.hide(); filterData(); } else { alert(res); }
        });
    });

    function deleteLabFromDashboard(id) {
    if(confirm("Delete lab record? This will remove the appointment too.")) {
        // Lab_samples.php ko request bhejein jo lab_appointments ko bhi handle kare
        $.get('lab_samples.php', { delete_id: id }, function(res) {
            filterData();
        });
    }
}

    function openWhatsAppDashboard(phone, pName, hName, date, time, price) {
    let formattedTime = formatTo12Hour(time); // Time convert kiya
    $.get('get_templates.php?category=dashboard', function(res) {
        let templates = JSON.parse(res);
        let html = '';
        if(templates.length === 0) {
            html = '<div class="p-3 text-center text-muted small">No dashboard templates found.</div>';
        } else {
            templates.forEach(t => {
                let msg = t.message_body
                    .replace(/{patient_name}/g, pName)
                    .replace(/{hospital_name}/g, hName)
                    .replace(/{date}/g, date)
                    .replace(/{time}/g, formattedTime) // Formatted time yahan use ho raha hai
                    .replace(/{price}/g, price);

                html += `<button onclick="sendMsg('${phone}', \`${encodeURIComponent(msg)}\`)" class="btn btn-outline-success w-100 mb-2 btn-sm text-start fw-bold" style="border-radius:10px;"><i class="bi bi-whatsapp me-2"></i> ${t.title}</button>`;
            });
        }
        $('#templateList').html(html); 
        waModal.show();
    });
}

function openWhatsAppLab(phone, pName, hName, details, units, cost, paid, rem, date, time) {
    let formattedTime = formatTo12Hour(time); // Time convert kiya
    $.get('get_templates.php?category=lab', function(res) {
        let templates = JSON.parse(res), html = '';
        if(templates.length === 0) {
            html = '<div class="p-3 text-center text-muted small">No lab templates found.</div>';
        } else {
            templates.forEach(t => {
                let msg = t.message_body
                    .replace(/{patient_name}/g, pName)
                    .replace(/{hospital_name}/g, hName)
                    .replace(/{work_details}/g, details)
                    .replace(/{units}/g, units)
                    .replace(/{total_amount}/g, "Rs. "+cost)
                    .replace(/{paid_amount}/g, "Rs. "+paid)
                    .replace(/{remaining_amount}/g, "Rs. "+rem)
                    .replace(/{appointment_date}/g, date)
                    .replace(/{appointment_time}/g, formattedTime); // Formatted time yahan use ho raha hai

                html += `<button onclick="sendMsg('${phone}', \`${encodeURIComponent(msg)}\`)" class="btn btn-outline-success w-100 mb-2 btn-sm text-start fw-bold" style="border-radius:10px;"><i class="bi bi-whatsapp me-2"></i> ${t.title}</button>`;
            });
        }
        $('#templateList').html(html); 
        waModal.show();
    });
}

    function sendMsg(phone, encodedMsg) {
        let waPhone = phone.startsWith('0') ? '92' + phone.substring(1) : phone;
        window.open("https://api.whatsapp.com/send?phone=" + waPhone + "&text=" + encodedMsg, '_blank');
        waModal.hide();
    }

    function printDashboardSlip(data) {
    // Helper function formatTo12Hour ko yahan use karein
    let time12 = formatTo12Hour(data.appointment_time);

    $('#slipHospitalTitle').text(data.h_name); 
    $('#s_name').text(data.patient_name); 
    $('#s_phone').text(data.phone_number);
    $('#s_age').text((data.age || '--') + " Years"); 
    $('#s_gender').text(data.gender || '--'); 
    
    // Date ko thora behtar format mein dikhane ke liye (Optional)
    $('#s_date').text(data.appointment_date);
    
    // Time ab 12-hour format mein show hoga
    $('#s_time').text(time12); 
    
    $('#s_proc').text(data.procedure_name || '--'); 
    $('#s_price').text("Rs. " + (data.price || '0'));
    
    // Choti si delay taake DOM update ho jaye phir print window khule
    setTimeout(function() {
        window.print();
    }, 100);
}
function printLabSlip(data) {
    let time12 = formatTo12Hour(data.appointment_time);
    let rem = Math.round(data.cost - data.paid_amount);

    $('#slipHospitalTitle').text(data.h_name); 
    $('#s_name').text(data.patient_name); 
    $('#s_phone').text(data.patient_phone);
    
    // Age aur Gender display logic
    let ageTxt = (data.age && data.age !== '--') ? data.age + " Years" : "-- Years";
    $('#s_age').text(ageTxt); 
    $('#s_gender').text(data.gender || "--"); 
    
    $('#s_date').text(data.appointment_date);
    $('#s_time').text(time12); 
    
    $('#s_proc').text(data.sample_details + " (" + (data.units || 0) + " Units)"); 
    $('#s_price').text("Total: Rs. " + data.cost + " | Rem: Rs. " + rem);
    
    setTimeout(function() {
        window.print();
    }, 150);
}
</script>
<?php include('print_slip_template.php'); ?>
</body>
</html>