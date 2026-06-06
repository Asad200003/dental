<?php
session_start();
if(!isset($_SESSION['doctor_auth'])){
    header("Location: login.php");
    exit();
}
include('db.php');
date_default_timezone_set('Asia/Karachi');

$m = isset($_GET['m']) ? $_GET['m'] : date('m');
$y = isset($_GET['y']) ? $_GET['y'] : date('Y');

$date_from = isset($_GET['d_f']) ? $_GET['d_f'] : ''; 
$date_to = isset($_GET['d_t']) ? $_GET['d_t'] : ''; 

$selected_hospitals = isset($_GET['hospitals']) ? $_GET['hospitals'] : []; 
$eye_state = isset($_GET['eye']) ? $_GET['eye'] : 'hidden';

$hosp_list = mysqli_query($conn, "SELECT id, name FROM hospitals ORDER BY name ASC");

$hosp_filter_appt = "";
$hosp_filter_lab = "";
if (!empty($selected_hospitals)) {
    $ids = implode(',', array_map('intval', $selected_hospitals));
    $hosp_filter_appt = " AND a.hospital_id IN ($ids)";
    $hosp_filter_lab = " AND (SELECT id FROM hospitals WHERE name = ls.lab_name LIMIT 1) IN ($ids)";
}

// Fixed Query: phone_number aliases added correctly
$query = "SELECT * FROM (
            SELECT 
                a.id, 
                a.appointment_date as record_date, 
                a.appointment_time as record_time, 
                a.patient_name, 
                a.phone_number as display_phone, 
                h.name as h_name, 
                a.procedure_name as procedure_text, 
                a.price,
                'appointment' as type
            FROM appointments a
            JOIN hospitals h ON a.hospital_id = h.id
            WHERE a.status = 'Completed' AND a.source = 'normal' $hosp_filter_appt
            
            UNION ALL
            
            SELECT 
                ls.id, 
                ls.sent_date as record_date, 
                COALESCE(la.appointment_time, '') as record_time, 
                ls.patient_name, 
                ls.patient_phone as display_phone, 
                ls.lab_name as h_name, 
                CONCAT('Lab: ', ls.sample_details) as procedure_text, 
                ls.cost as price,
                'sample' as type
            FROM lab_samples ls
            LEFT JOIN lab_appointments la ON ls.id = la.lab_entry_id
            WHERE ls.status = 'Completed' $hosp_filter_lab
          ) as combined_data
          WHERE 1=1";

if (!empty($date_from) && !empty($date_to)) {
    $query .= " AND record_date BETWEEN '$date_from' AND '$date_to'";
    $display_title = date('d M Y', strtotime($date_from)) . " - " . date('d M Y', strtotime($date_to));
} elseif (!empty($date_from)) {
    $query .= " AND record_date = '$date_from'";
    $display_title = date('d M, Y', strtotime($date_from));
} elseif ($m == 'all') {
    $query .= " AND YEAR(record_date) = '$y'";
    $display_title = "Full Year $y";
} else {
    $query .= " AND MONTH(record_date) = '$m' AND YEAR(record_date) = '$y'";
    $display_title = date('F Y', mktime(0,0,0,(int)$m,1,(int)$y));
}

$query .= " ORDER BY record_date ASC, record_time ASC";
$result = mysqli_query($conn, $query);

$total_earnings = 0;
$total_appointments = mysqli_num_rows($result);
$hosp_stats = [];

while($row = mysqli_fetch_assoc($result)) {
    $total_earnings += (float)$row['price'];
    $hosp_name = $row['h_name'];
    $hosp_stats[$hosp_name] = ($hosp_stats[$hosp_name] ?? 0) + (float)$row['price'];
}
mysqli_data_seek($result, 0);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <?php include('meta_icons.php'); ?>
    <title>Financial Summary</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    
    <style>
        :root { --sidebar-bg: #0f172a; --bg-light: #f1f5f9; --primary: #2563eb; --success: #10b981; }
        body { background-color: var(--bg-light); font-family: 'Inter', sans-serif; font-size: 13px; color: #1e293b; }
        .main-content { margin-left: 240px; padding: 24px; transition: 0.3s; }
        .stat-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 1.25rem; height: 100%; box-shadow: 0 1px 2px rgba(0,0,0,0.05); }
        .stat-label { font-size: 10px; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px; }
        .stat-value { font-size: 20px; font-weight: 800; color: #0f172a; }
        .card { background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); overflow: hidden; }
        .table thead th { background: #f8fafc; font-size: 11px; font-weight: 600; text-transform: uppercase; color: #64748b; padding: 16px; }
        .form-control, .form-select { border-radius: 8px; border: 1px solid #e2e8f0; height: 40px; font-size: 13px; }

        #pdfHeader { display: none; }

        @media print {
            @page { margin: 0.5cm; size: auto; }
            .sidebar, .no-print, form, .btn { display: none !important; }
            .main-content { margin-left: 0 !important; padding: 0 !important; }
            #pdfHeader { display: block !important; border-bottom: 2px solid #000; padding-bottom: 10px; margin-bottom: 25px; }
            body { background-color: #fff !important; margin: 0; }
            .card { border: none !important; box-shadow: none !important; }
            .table { width: 100% !important; border-collapse: collapse !important; }
            .table th { background-color: #f8fafc !important; color: #000 !important; border-bottom: 1px solid #000 !important; }
            .hideable-amount { color: #000 !important; visibility: visible !important; }
        }


        @media (max-width: 768px) {
            .main-content { margin-left: 0; padding: 12px; padding-bottom: 100px; }
            .mobile-hide { display: none !important; }
            .stat-value { font-size: 18px; }
            .stat-card { padding: 1rem; }
            .table-responsive td { padding: 12px 8px !important; }
        }

    </style>
</head>
<body>

<div class="sidebar no-print"><?php include('sidebar.php'); ?></div>

<div class="main-content">
    
    <div id="pdfHeader">
        <div class="d-flex justify-content-between align-items-end">
            <div>
                <h2 class="fw-bold mb-0">DR. Alpha</h2>
                <p class="mb-1 text-uppercase small" style="letter-spacing:1px;">Financial Transcript / Statement</p>
            </div>
            <div class="text-end">
                <p class="mb-0 small"><strong>Period:</strong> <?php echo $display_title; ?></p>
                <p class="mb-0 small"><strong>Issued:</strong> <?php echo date('d-M-Y'); ?></p>
            </div>
        </div>
        <div class="mt-4 row">
            <div class="col-4">
                <div class="small text-muted text-uppercase fw-bold" style="font-size:10px;">Total Earnings</div>
                <h4 class="fw-bold">Rs. <?php echo number_format($total_earnings); ?></h4>
            </div>
            <div class="col-4">
                <div class="small text-muted text-uppercase fw-bold" style="font-size:10px;">Total Cases</div>
                <h4 class="fw-bold"><?php echo $total_appointments; ?></h4>
            </div>
            <div class="col-4 text-end">
                <div class="small text-muted text-uppercase fw-bold" style="font-size:10px;">Hospitals Breakdown</div>
                <?php foreach($hosp_stats as $name => $amount): ?>
                    <div class="small"><strong><?php echo $name; ?>:</strong> Rs. <?php echo number_format($amount); ?></div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-4 no-print">
        <div>
            <h4 class="fw-bold mb-1 text-dark">Financial Summary</h4>
            <p class="text-muted small mb-0">Records for: <strong><?php echo $display_title; ?></strong></p>
        </div>
        <div class="d-flex gap-2">
            <button onclick="toggleAmounts()" class="btn btn-light border fw-bold btn-sm shadow-sm">
                <i id="eyeIcon" class="bi bi-eye-fill"></i>
            </button>
            <button onclick="window.print()" class="btn btn-dark fw-bold btn-sm shadow-sm">
                <i class="bi bi-printer me-md-2"></i> <span class="d-none d-md-inline">Print / Download PDF</span>
            </button>
        </div>
    </div>

    <div class="row g-2 g-md-3 mb-4 no-print">
        <div class="col-6 col-md-4">
            <div class="stat-card">
                <div class="stat-label">Earnings</div>
                <div class="stat-value text-success hideable-amount" data-value="Rs.<?php echo number_format($total_earnings); ?>">Rs.<?php echo number_format($total_earnings); ?></div>
            </div>
        </div>
        <div class="col-6 col-md-4">
            <div class="stat-card">
                <div class="stat-label">Cases</div>
                <div class="stat-value text-primary"><?php echo $total_appointments; ?></div>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="stat-card">
                <div class="stat-label">Hospital Breakdown</div>
                <div class="mt-2" style="max-height: 80px; overflow-y: auto;">
                    <?php if(!empty($hosp_stats)): foreach($hosp_stats as $name => $amount): ?>
                        <div class="d-flex justify-content-between small mb-1">
                            <span class="text-muted text-truncate me-2"><?php echo $name; ?>:</span>
                            <span class="fw-bold text-dark hideable-amount" data-value="Rs.<?php echo number_format($amount); ?>">Rs.<?php echo number_format($amount); ?></span>
                        </div>
                    <?php endforeach; endif; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="card p-3 mb-4 no-print">
        <form method="GET" id="filterForm" class="row g-2 align-items-end">
            <input type="hidden" name="eye" id="eyeInput" value="<?php echo $eye_state; ?>">
            <div class="col-12 col-md-3">
                <label class="small fw-bold text-muted mb-1">Search Patient</label>
                <input type="text" id="patientSearch" class="form-control" placeholder="Name or Number...">
            </div>
            <div class="col-12 col-md-2">
                <label class="small fw-bold text-muted mb-1">Hospitals</label>
                <select name="hospitals[]" class="form-select select2-hosp" multiple="multiple">
                    <?php mysqli_data_seek($hosp_list, 0); while($h = mysqli_fetch_assoc($hosp_list)): ?>
                        <option value="<?php echo $h['id']; ?>" <?php echo in_array($h['id'], $selected_hospitals) ? 'selected' : ''; ?>>
                            <?php echo $h['name']; ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="col-6 col-md-2">
                <label class="small fw-bold text-muted mb-1">From</label>
                <input type="date" name="d_f" class="form-control" value="<?php echo $date_from; ?>">
            </div>
            <div class="col-6 col-md-2">
                <label class="small fw-bold text-muted mb-1">To</label>
                <input type="date" name="d_t" class="form-control" value="<?php echo $date_to; ?>">
            </div>
            <div class="col-4 col-md-1">
    <label class="small fw-bold text-muted mb-1">Month</label>
    <select name="m" class="form-select">
        <option value="all" <?php echo ($m == 'all') ? 'selected' : ''; ?>>All</option>
        <?php for($i=1; $i<=12; $i++) {
            $val = sprintf("%02d", $i);
            echo "<option value='$val' ".($val==$m?'selected':'').">".date('M', mktime(0,0,0,$i,1))."</option>";
        } ?>
    </select>
</div>
<div class="col-4 col-md-1">
    <label class="small fw-bold text-muted mb-1">Year</label>
    <select name="y" class="form-select">
        <?php 
        $current_year = date('Y');
        for($i=$current_year; $i>=$current_year-5; $i--) {
            echo "<option value='$i' ".($y==$i?'selected':'').">$i</option>";
        } ?>
    </select>
</div>
<div class="col-4 col-md-1">
    <button type="submit" class="btn btn-primary w-100 fw-bold shadow-sm" title="Apply Filters">
        <i class="bi bi-funnel-fill"></i>
    </button>
</div>
        </form>
    </div>

    <div class="card shadow-sm border-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle" id="summaryTable">
                <thead>
                    <tr>
                        <th class="ps-4">Date & Time</th>
                        <th style="min-width: 150px;">Patient & Phone</th>
                        <th>Location</th>
                        <th>Procedure / Lab Details</th>
                        <th class="no-print text-center">View</th>
                        <th class="text-end pe-4">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(mysqli_num_rows($result) > 0) {
                        mysqli_data_seek($result, 0);
                        while($row = mysqli_fetch_assoc($result)) { ?>
                        <tr class="patient-row">
                            <td class="ps-4">
                                <div class="fw-bold"><?php echo date('d M Y', strtotime($row['record_date'])); ?></div>
                                <div class="text-muted small" style="font-size:10px;">
                                    <?php echo (!empty($row['record_time']) && $row['record_time'] != '00:00:00') ? date('h:i A', strtotime($row['record_time'])) : "-- : --"; ?>
                                </div>
                            </td>
                            <td class="search-cell">
                                <div class="fw-semibold text-dark"><?php echo $row['patient_name']; ?></div>
                                <div class="text-muted small"><?php echo $row['display_phone']; ?></div>
                            </td>
                            <td><?php echo $row['h_name']; ?></td>
                            <td>
                                <?php echo ($row['type'] == 'sample') ? str_replace('Lab:', '<span class="fw-bold text-dark">Lab:</span>', $row['procedure_text']) : $row['procedure_text']; ?>
                            </td>
                            <td class="no-print text-center">
                                <button onclick="viewDetails(<?php echo $row['id']; ?>, '<?php echo ($row['type'] == 'sample' ? 'lab' : 'normal'); ?>')" class="btn btn-light btn-sm text-info border shadow-sm">
                                    <i class="bi bi-person-vcard"></i>
                                </button>
                            </td>
                            <td class="text-end pe-4">
                                <div class="fw-bold text-success hideable-amount" data-value="Rs.<?php echo number_format($row['price']); ?>">
                                    Rs.<?php echo number_format($row['price']); ?>
                                </div>
                            </td>
                        </tr>
                    <?php } } else { ?>
                        <tr><td colspan="6" class="text-center py-4">No records found.</td></tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="appModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" id="modalContent" style="border-radius:15px;"></div>
    </div>
</div>

<div class="d-md-none no-print"><?php include('mobile_nav.php'); ?></div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    $(document).ready(function() {
        $('.select2-hosp').select2({ placeholder: "All", allowClear: true, width: '100%' });

        // Search Functionality
        $("#patientSearch").on("keyup", function() {
            var value = $(this).val().toLowerCase();
            $("#summaryTable tbody tr").filter(function() {
                $(this).toggle($(this).find(".search-cell").text().toLowerCase().indexOf(value) > -1)
            });
        });

        if("<?php echo $eye_state; ?>" === 'visible') { applyShow(); } else { applyHide(); }
    });

    function viewDetails(id, type = 'normal') {
        $('#modalContent').html('<div class="p-5 text-center"><div class="spinner-border text-primary"></div></div>');
        $('#appModal').modal('show');
        let targetFile = (type === 'lab') ? 'get_lab_details.php' : 'get_view_details.php';
        $.get(targetFile, { id: id }, function(data) { $('#modalContent').html(data); });
    }

    function applyHide() {
        $('.hideable-amount').text('Rs. ****');
        $('#eyeIcon').removeClass('bi-eye-fill').addClass('bi-eye-slash-fill');
        $('#eyeInput').val('hidden');
    }

    function applyShow() {
        $('.hideable-amount').each(function() { $(this).text($(this).attr('data-value')); });
        $('#eyeIcon').removeClass('bi-eye-slash-fill').addClass('bi-eye-fill');
        $('#eyeInput').val('visible');
    }

    function toggleAmounts() { ($('#eyeInput').val() === 'visible') ? applyHide() : applyShow(); }

    window.onbeforeprint = function() { applyShow(); };
    window.onafterprint = function() { if($('#eyeInput').val() === 'hidden') applyHide(); };
</script>

</body>
</html>