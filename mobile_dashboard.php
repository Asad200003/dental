<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
if(!isset($_SESSION['doctor_auth'])){ header("Location: login.php"); exit(); }
include('db.php');
date_default_timezone_set('Asia/Karachi');


$date = date('Y-m-d');
$all_hospitals = mysqli_query($conn, "SELECT id, name FROM hospitals ORDER BY name ASC");


$sql = "SELECT a.*, h.name as h_name FROM appointments a JOIN hospitals h ON a.hospital_id = h.id WHERE a.appointment_date = '$date' ORDER BY a.appointment_time ASC";
$initial_res = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Dental Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        :root { --sidebar-bg: #0f172a; --bg-light: #f1f5f9; --primary: #2563eb; }
        body { background-color: var(--bg-light); font-family: 'Inter', sans-serif; font-size: 13px; color: #1e293b; }
        .sidebar { background: var(--sidebar-bg); color: #fff; min-height: 100vh; width: 240px; position: fixed; left: 0; top: 0; z-index: 1000; }
        .main-content { margin-left: 240px; padding: 24px; transition: 0.3s; }
       
        .nav-link { color: #94a3b8; font-weight: 500; padding: 12px 16px; border-radius: 8px; margin-bottom: 4px; transition: 0.3s; text-decoration: none; display: block; }
        .nav-link:hover, .nav-link.active { background: #1e293b; color: #fff; }
        .nav-link.active { background: var(--primary); }
        .main-content { margin-left: 240px; padding: 24px; transition: 0.3s; }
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
            .mobile-header { background: #fff; padding: 15px; border-bottom: 1px solid #eee; position: sticky; top:0; z-index:1000; }
            .stats-scroll { display: flex; overflow-x: auto; gap: 10px; padding: 15px; scrollbar-width: none; }
            .mobile-stat-card { min-width: 100px; background: #fff; padding: 10px; border-radius: 12px; text-align: center; border: 1px solid #e2e8f0; }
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
            <h5 class="fw-bold mb-0 text-primary">DR. HASHIR</h5>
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
        <button onclick="openAddModal()" class="btn btn-primary px-4 fw-bold shadow-sm" style="border-radius: 10px;">+ New Entry</button>
    </div>

    <div id="stats_area" class="row g-3 mb-4 desktop-only">
        <?php 
        mysqli_data_seek($all_hospitals, 0);
        while($h = mysqli_fetch_assoc($all_hospitals)): 
            $hid = $h['id'];
            $st_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM appointments WHERE hospital_id = '$hid' AND appointment_date = '$date'"))['total'];
        ?>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-label"><?php echo $h['name']; ?></div>
                    <div class="stat-value text-primary"><?php echo $st_count; ?></div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>

    <div id="stats_area_m" class="stats-scroll d-md-none">
        <?php 
        mysqli_data_seek($all_hospitals, 0);
        while($h = mysqli_fetch_assoc($all_hospitals)): 
            $hid = $h['id'];
            $st_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM appointments WHERE hospital_id = '$hid' AND appointment_date = '$date'"))['total'];
        ?>
            <div class="mobile-stat-card"><div style="font-size:10px; font-weight:700; color:#64748b;"><?php echo $h['name']; ?></div><div style="font-size:20px; font-weight:800; color:#2563eb;"><?php echo $st_count; ?></div></div>
        <?php endwhile; ?>
    </div>

    <div class="desktop-only filter-wrapper shadow-sm mb-4">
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

    <div id="data_area">
        <div class="table-card shadow-sm desktop-only">
            <table class="table table-hover mb-0 align-middle">
                <thead><tr><th>Schedule</th><th>Patient Info</th><th>Location</th><th>Procedure</th><th>Status</th><th class="text-center">Manage</th></tr></thead>
                <tbody>
                    <?php if(mysqli_num_rows($initial_res) > 0): 
                        mysqli_data_seek($initial_res, 0);
                        while($row = mysqli_fetch_assoc($initial_res)): 
                            $wa = (substr($row['phone_number'], 0, 1) == "0") ? "92" . substr($row['phone_number'], 1) : $row['phone_number'];
                    ?>
                        <tr>
                            <td><strong><?php echo date('h:i A', strtotime($row['appointment_time'])); ?></strong><br><small class="text-muted"><?php echo date('d M', strtotime($row['appointment_date'])); ?></small></td>
                            <td><strong><?php echo $row['patient_name']; ?></strong><br><?php echo $row['phone_number']; ?></td>
                            <td><span class="badge bg-light text-dark border"><?php echo $row['h_name']; ?></span></td>
                            <td><?php echo $row['procedure_name'] ?: '--'; ?></td>
                            <td><span class="badge status-<?php echo strtolower($row['status']); ?>"><?php echo $row['status']; ?></span></td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-1">
                                    <a href="https://wa.me/<?php echo $wa; ?>" target="_blank" class="btn btn-light btn-sm text-success border shadow-sm"><i class="bi bi-chat-dots"></i></a>
                                    <button onclick="openEditModal(<?php echo $row['id']; ?>)" class="btn btn-light btn-sm text-primary border shadow-sm"><i class="bi bi-pencil-square"></i></button>
                                    <button onclick="deleteDirect(<?php echo $row['id']; ?>)" class="btn btn-light btn-sm text-danger border shadow-sm"><i class="bi bi-trash3"></i></button>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; else: ?>
                        <tr><td colspan="6" class="text-center py-5 text-muted fw-bold">No records found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="d-md-none">
            <?php if(mysqli_num_rows($initial_res) > 0): 
                mysqli_data_seek($initial_res, 0);
                while($row = mysqli_fetch_assoc($initial_res)): 
                    $wa = (substr($row['phone_number'], 0, 1) == "0") ? "92" . substr($row['phone_number'], 1) : $row['phone_number'];
                    $s_class = "status-" . strtolower($row['status']);
            ?>
                <div class="appointment-card shadow-sm">
                    <span class="status-badge-m <?php echo $s_class; ?>"><?php echo $row['status']; ?></span>
                    <div class="mb-2"><span class="time-badge-m"><?php echo date('h:i A', strtotime($row['appointment_time'])); ?> | <?php echo date('d M', strtotime($row['appointment_date'])); ?></span></div>
                    <div class="fw-bold text-dark mb-1" style="font-size:16px;"><?php echo $row['patient_name']; ?></div>
                    <div class="text-muted small mb-3"><i class="bi bi-geo-alt-fill text-danger me-1"></i> <?php echo $row['h_name']; ?></div>
                    <div class="d-flex gap-2">
                        <?php if($row['status'] == 'Confirmed'): ?>
                            <button onclick="markComplete(<?php echo $row['id']; ?>)" class="btn btn-sm btn-primary flex-fill fw-bold" style="border-radius:8px;">DONE</button>
                        <?php endif; ?>
                        <a href="https://wa.me/<?php echo $wa; ?>" class="btn btn-sm btn-outline-success px-3" style="border-radius:8px;"><i class="bi bi-whatsapp"></i></a>
                        <button onclick="openEditModal(<?php echo $row['id']; ?>)" class="btn btn-sm btn-outline-secondary px-3" style="border-radius:8px;"><i class="bi bi-pencil"></i></button>
                        <button onclick="deleteDirect(<?php echo $row['id']; ?>)" class="btn btn-sm btn-outline-danger px-3" style="border-radius:8px;"><i class="bi bi-trash"></i></button>
                    </div>
                </div>
            <?php endwhile; else: ?>
                <div class="text-center p-5 text-muted fw-bold">No appointments</div>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="d-md-none"><?php include('mobile_nav.php'); ?></div>
<div class="modal fade" id="appModal" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><div class="modal-content border-0 shadow-lg" id="modalContent" style="border-radius:15px;"></div></div></div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    function filterData() {
        let isMobile = window.innerWidth < 768;
        let search = isMobile ? $('#m_search').val() : $('#d_search').val();
        let date = isMobile ? $('#m_date').val() : $('#d_date').val();
        let hosp = isMobile ? $('#m_hosp').val() : $('#d_hosp').val();
        let status = isMobile ? $('#m_status').val() : $('#d_status').val();

        $.ajax({
            url: 'fetch_data.php',
            type: 'GET',
            data: { search: search, date_f: date, hosp: hosp, status_f: status, mobile: isMobile },
            dataType: 'json',
            success: function(res) {
                if(isMobile) {
                    $('#stats_area_m').html(res.stats);
                } else {
                    $('#stats_area').html(res.stats);
                    $('#desktop_date_text').text('Date: ' + date);
                }
                $('#data_area').html(res.data);
            }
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
        if(confirm('Sajid Bhai, delete kar dain?')) {
            $.post('delete_appointment.php', { id: id }, function() { filterData(); });
        }
    }

    const appModal = new bootstrap.Modal(document.getElementById('appModal'));
    function openEditModal(id) { $.get('get_edit_form.php?id=' + id, data => { $('#modalContent').html(data); appModal.show(); }); }
    function openAddModal() { $.get('get_add_form.php', data => { $('#modalContent').html(data); appModal.show(); }); }


</script>
</body>
</html>