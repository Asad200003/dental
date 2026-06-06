<?php
include('db.php');
if (!isset($conn) && isset($con)) { $conn = $con; }
date_default_timezone_set('Asia/Karachi');


// --- ACTION HANDLERS ---
if(isset($_POST['action']) && $_POST['action'] == 'done_lab_sample') {
    $id = mysqli_real_escape_string($conn, $_POST['done_id']);
    $paid = mysqli_real_escape_string($conn, $_POST['new_paid']);
    mysqli_query($conn, "UPDATE lab_samples SET status='Completed', paid_amount='$paid' WHERE id='$id'");
    mysqli_query($conn, "UPDATE lab_appointments SET status='Completed' WHERE lab_entry_id='$id'");
    echo "success"; exit();
}


$search   = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$hosp_id  = isset($_GET['hosp']) ? mysqli_real_escape_string($conn, $_GET['hosp']) : '';
$date     = isset($_GET['date_f']) ? mysqli_real_escape_string($conn, $_GET['date_f']) : date('Y-m-d');
$status_f = isset($_GET['status_f']) ? mysqli_real_escape_string($conn, $_GET['status_f']) : '';
$isMobile = (isset($_GET['mobile']) && $_GET['mobile'] === 'true');


// Stats Logic
$all_hospitals = mysqli_query($conn, "SELECT id, name FROM hospitals WHERE status = 'active' ORDER BY name ASC");
$stats_html = '';
while($h = mysqli_fetch_assoc($all_hospitals)) {
    $hid = $h['id'];
    $q_count = "SELECT SUM(total) as grand_total FROM (
        SELECT COUNT(*) as total FROM appointments WHERE hospital_id = '$hid' AND appointment_date = '$date' AND source='normal'
        UNION ALL
        SELECT COUNT(*) as total FROM lab_appointments WHERE hospital_id = '$hid' AND appointment_date = '$date'
    ) as combined_stats";
   
    $res_count = mysqli_fetch_assoc(mysqli_query($conn, $q_count));
    $count = round($res_count['grand_total'] ?? 0);


    // fetch_data.php mein ye block confirm karein
// fetch_data.php mein is block ko replace karein
if($isMobile) {
    $stats_html .= '
    <div class="mobile-stat-card shadow-sm" style="min-width: 100px; background: #fff; padding: 8px; border-radius: 10px; flex-shrink: 0; border: 1px solid #e2e8f0;">
        <div style="font-size: 9px; font-weight: 700; color: #64748b; text-transform: uppercase; margin-bottom: 2px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">'.$h['name'].'</div>
        <div style="font-size: 18px; font-weight: 800; color: #1e293b; line-height: 1;">'.$count.'</div>
    </div>';
}else {
        $stats_html .= '<div class="col-md-3"><div class="stat-card"><div class="stat-label">'.$h['name'].'</div><div class="stat-value text-primary">'.$count.'</div></div></div>';
    }
}


// Data Queries
$sql_norm = "SELECT a.*, h.name as h_name, 'normal' as source FROM appointments a JOIN hospitals h ON a.hospital_id = h.id WHERE a.appointment_date = '$date' AND a.source = 'normal'";
if(!empty($search))   $sql_norm .= " AND (a.patient_name LIKE '%$search%' OR a.phone_number LIKE '%$search%')";
if(!empty($hosp_id))  $sql_norm .= " AND a.hospital_id = '$hosp_id'";
if(!empty($status_f)) $sql_norm .= " AND a.status = '$status_f'";


$sql_lab = "SELECT ls.*, la.appointment_date, la.appointment_time, la.status as lab_status, h.name as h_name, 'lab' as source
            FROM lab_appointments la
            JOIN lab_samples ls ON la.lab_entry_id = ls.id
            JOIN hospitals h ON la.hospital_id = h.id
            WHERE la.appointment_date = '$date'";


if(!empty($search))   $sql_lab .= " AND (ls.patient_name LIKE '%$search%' OR ls.patient_phone LIKE '%$search%')";
if(!empty($hosp_id))  $sql_lab .= " AND la.hospital_id = '$hosp_id'";


if($status_f == 'Confirmed') {
    $sql_lab .= " AND (la.status = 'Appointed' OR la.status = 'Confirmed')";
} elseif(!empty($status_f)) {
    $sql_lab .= " AND la.status = '$status_f'";
}


$sql_lab .= " GROUP BY ls.id ORDER BY la.appointment_time ASC";


$res_norm = mysqli_query($conn, $sql_norm);
$res_lab  = mysqli_query($conn, $sql_lab);


$data_html = '';


function getButtons($row, $isMobile) {
    $btn = '';
    if($row['source'] == 'normal') {
        $rowData = htmlspecialchars(json_encode($row), ENT_QUOTES, 'UTF-8');
        $labBtn = "<button onclick=\"window.location.href='add_to_lab_queue.php?id={$row['id']}'\" class='btn btn-sm btn-light border text-warning shadow-sm' title='Send to Lab'><i class='bi bi-funnel'></i></button>";
        if($row['status'] == 'Confirmed') {
            $btn .= "<button onclick='markComplete({$row['id']})' class='btn btn-sm ".($isMobile?'btn-primary flex-fill':'btn-light text-success border shadow-sm')."'>".($isMobile?'DONE':'<i class="bi bi-check2-circle"></i>')."</button>";
            $btn .= $labBtn;
            $btn .= "<button onclick=\"openWhatsAppDashboard('{$row['phone_number']}', '{$row['patient_name']}', '{$row['h_name']}', '{$row['appointment_date']}', '{$row['appointment_time']}', '{$row['price']}')\" class='btn btn-sm btn-light text-success border shadow-sm'><i class='bi bi-whatsapp'></i></button>";
            $btn .= "<button onclick='openEditModal({$row['id']})' class='btn btn-sm btn-light text-primary border shadow-sm'><i class='bi bi-pencil'></i></button>";
            $btn .= "<button onclick='printDashboardSlip($rowData)' class='btn btn-sm btn-light text-dark border shadow-sm'><i class='bi bi-printer'></i></button>";
        } else {
            $btn .= $labBtn . "<button onclick='viewDetails({$row['id']})' class='btn btn-sm btn-light text-info border shadow-sm'><i class='bi bi-person-vcard'></i></button>";
        }
        $btn .= "<button onclick='deleteDirect({$row['id']})' class='btn btn-sm btn-light text-danger border shadow-sm'><i class='bi bi-trash'></i></button>";
    } else {
        $rem = round($row['cost'] - $row['paid_amount']);
        $labRowData = htmlspecialchars(json_encode($row), ENT_QUOTES, 'UTF-8');
       
        if($row['status'] == 'Completed') {
            // Sirf Details aur Delete button jab lab entry complete ho jaye
            $btn .= "<button onclick='viewDetails({$row['id']}, \"lab\")' class='btn btn-sm btn-light text-info border shadow-sm' title='View Lab Details'><i class='bi bi-person-vcard'></i></button>";
        } else {
            $btn .= "<button onclick='handleDoneClick(\"{$row['cost']}\",\"{$row['paid_amount']}\",\"$rem\",\"{$row['id']}\")' class='btn btn-sm ".($isMobile?'btn-primary flex-fill':'btn-light text-success border shadow-sm')."'>".($isMobile?'DONE':'<i class="bi bi-check2-circle"></i>')."</button>";
            $btn .= "<button onclick=\"openWhatsAppLab('{$row['patient_phone']}', '{$row['patient_name']}', '{$row['h_name']}', '{$row['sample_details']}', '{$row['units']}', '{$row['cost']}', '{$row['paid_amount']}', '$rem', '{$row['appointment_date']}', '{$row['appointment_time']}')\" class='btn btn-sm btn-light text-success border shadow-sm'><i class='bi bi-whatsapp'></i></button>";
            $btn .= "<button class='btn btn-sm btn-light text-primary border shadow-sm appoint-btn' data-id='{$row['id']}'><i class='bi bi-pencil'></i></button>";
            $btn .= "<button onclick='printLabSlip($labRowData)' class='btn btn-sm btn-light text-dark border shadow-sm'><i class='bi bi-printer'></i></button>";
        }
        $btn .= "<button onclick='deleteLabFromDashboard({$row['id']})' class='btn btn-sm btn-light text-danger border shadow-sm'><i class='bi bi-trash'></i></button>";
    }
    return $btn;
}


// Normal Entries Process
while($row = mysqli_fetch_assoc($res_norm)) {
    if($isMobile) {
    // 1. Time aur Date ko behtar format mein convert kiya
    $f_time = date('h:i A', strtotime($row['appointment_time']));
    $f_date = date('d-M-Y', strtotime($row['appointment_date']));
   
    // 2. Price se decimal (.00) khatam kiya
    $price = round($row['price'] ?? 0);
   
    // 3. Agar procedure nahi hai toh 'No Procedure' likha aaye
    $proc = $row['procedure_name'] ?: 'No Procedure';
   
    // 4. Status ki class set ki (Confirmed/Completed)
    $s_class = "status-" . strtolower($row['status']);


    // 5. Ye hai pura "Old Card" layout jo aapko pasand tha
    $data_html .= "
    <div class='appointment-card shadow-sm'>
        <span class='status-badge-m $s_class'>{$row['status']}</span>
       
        <div class='mb-2'><span class='time-badge-m'>$f_time | $f_date</span></div>
       
        <div class='fw-bold mb-1 text-dark' style='font-size:16px;'>{$row['patient_name']}</div>
       
        <div class='text-muted small mb-1'>
            <i class='bi bi-geo-alt-fill text-danger me-1'></i> {$row['h_name']}
            <span class='fw-bold text-success ms-2'>Rs. $price</span>
        </div>
       
        <div class='text-muted small mb-3'>
            <i class='bi bi-capsule text-primary me-1'></i> $proc
        </div>


        <div class='d-flex gap-2 align-items-center'>
            ".getButtons($row, true)."
        </div>
    </div>";
} else {
        $formatted_date_time = "<strong>".date('h:i A', strtotime($row['appointment_time']))."</strong><br><small class='text-muted'>".date('d-m-Y', strtotime($row['appointment_date']))."</small>";
        $data_html .= "<tr><td>$formatted_date_time</td><td><strong>{$row['patient_name']}</strong><br><small class='text-muted'>{$row['phone_number']}</small></td><td><span class='badge bg-light text-dark border'>{$row['h_name']}</span></td><td>{$row['procedure_name']}<br><small class='text-success fw-bold'>Rs. {$row['price']}</small></td><td><span class='badge status-".strtolower($row['status'])."'>{$row['status']}</span></td><td class='text-center'><div class='d-flex justify-content-center gap-1'>".getButtons($row, false)."</div></td></tr>";
    }
}


// Table Wrapper Open if Desktop
if(!$isMobile) {
    $temp_data = $data_html;
    $data_html = '<div class="table-card shadow-sm"><table class="table table-hover mb-0 align-middle"><thead><tr><th>Schedule</th><th>Patient Details</th><th>Location</th><th>Work & Price</th><th>Status</th><th class="text-center">Manage</th></tr></thead><tbody>';
    $data_html .= $temp_data;
}


// Lab Entries Process
while($row = mysqli_fetch_assoc($res_lab)) {
    // Age/Gender fetch kar rahay hain specifically
    $p_phone = $row['patient_phone'];
    $extra_q = mysqli_query($conn, "SELECT age, gender FROM appointments WHERE phone_number = '$p_phone' LIMIT 1");
    $extra = mysqli_fetch_assoc($extra_q);
    $row['age'] = $extra['age'] ?? '--';
    $row['gender'] = $extra['gender'] ?? '--';

    $rem = round($row['cost'] - $row['paid_amount']);
    $display_status = ($row['status'] == 'Appointed') ? 'Confirmed' : $row['status'];
    $status_class = ($display_status == 'Confirmed') ? 'status-confirmed' : 'status-completed';

    if($isMobile) {
        $f_time = date('h:i A', strtotime($row['appointment_time']));
        $f_date = date('d-M-Y', strtotime($row['appointment_date']));
        $lab_price = round($row['cost'] ?? 0);
        $lab_proc = $row['sample_details'] ?: 'Lab Work';
        $s_class = ($display_status == 'Confirmed') ? 'status-confirmed' : 'status-completed';

        // MOBILE VERSION: Tag Color Sky Blue
$data_html .= "
<div class='appointment-card shadow-sm'>
    <span class='status-badge-m $s_class'>$display_status</span>
    
    <div class='mb-2'><span class='time-badge-m'>$f_time | $f_date</span></div>
    
    <div class='fw-bold mb-1 text-dark' style='font-size:16px;'>
        {$row['patient_name']}
        <span style='font-size: 10px; background: #e0f2fe; color: #0369a1; padding: 2px 8px; border-radius: 4px; margin-left: 5px; vertical-align: middle; font-weight: 800; border: 1px solid #bae6fd;'>LAB</span>
    </div>
            
            <div class='text-muted small mb-1'>
                <i class='bi bi-geo-alt-fill text-danger me-1'></i> {$row['h_name']}
                <span class='fw-bold text-success ms-2'>Rs. $lab_price</span>
            </div>
            
            <div class='text-muted small mb-3'>
                <i class='bi bi-capsule text-primary me-1'></i> $lab_proc
            </div>

            <div class='d-flex gap-2 align-items-center'>
                ".getButtons($row, true)."
            </div>
        </div>";
    } else {
        $formatted_lab_date = "<strong>".date('h:i A', strtotime($row['appointment_time']))."</strong><br><small class='text-muted'>".date('d-m-Y', strtotime($row['appointment_date']))."</small>";
        
        // DESKTOP VERSION: Background color Navy Blue ki halki tone ya Navy Blue Tag
        $data_html .= "<tr>
            <td>$formatted_lab_date</td>
            <td>
                <strong>{$row['patient_name']}</strong> 
                <span class='badge' style='background-color: #e0f2fe; color: #0369a1; font-size: 10px; border: 1px solid #bae6fd; font-weight: 700;'>LAB</span>
                <br><small class='text-muted'>{$row['patient_phone']}</small>
            </td>
            <td><span class='badge bg-light text-dark border'>{$row['h_name']}</span></td>
            <td>{$row['sample_details']}<br><small class='text-success fw-bold'>Rs. " . round($row['cost']) . "</small></td>
            <td><span class='badge $status_class'>$display_status</span></td>
            <td class='text-center'><div class='d-flex justify-content-center gap-1'>".getButtons($row, false)."</div></td>
        </tr>";
    }
}


echo json_encode(['stats' => $stats_html, 'data' => $data_html]);
?>
