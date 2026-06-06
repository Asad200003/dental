<?php
session_start();
if(!isset($_SESSION['doctor_auth'])){
    header("Location: login.php");
    exit();
}
include('db.php');
date_default_timezone_set('Asia/Karachi');

$active_tab = isset($_GET['tab']) ? $_GET['tab'] : 'hosp';
$error_msg = "";
$clash_with = "";


function hasDayClashMobile($days1_str, $days2_str) {
    
    $arr1 = array_map('trim', explode(',', $days1_str));
    $arr2 = array_map('trim', explode(',', $days2_str));
    $common_days = array_intersect($arr1, $arr2);
    return count($common_days) > 0;
}


if(isset($_POST['add_hosp'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $new_start = $_POST['start_time'];
    $new_end = $_POST['end_time'];
    $new_timing = $new_start . " - " . $new_end;
    $days_str = isset($_POST['days']) ? implode(', ', $_POST['days']) : 'Mon, Tue, Wed, Thu, Fri, Sat, Sun';

    if ($new_start >= $new_end) {
        header("Location: manage_clinics.php?tab=hosp&msg=invalid_range");
        exit();
    }

    $clash_found = false;
    $check_query = mysqli_query($conn, "SELECT * FROM hospitals WHERE status = 'active' AND ('$new_start' < end_t) AND ('$new_end' > start_t)");
    
    while($row = mysqli_fetch_assoc($check_query)) {
        if (hasDayClashMobile($days_str, $row['days'])) {
            $clash_found = true;
            $clash_with = $row['name'];
            break;
        }
    }

    if($clash_found) {
        header("Location: manage_clinics.php?tab=hosp&msg=clash&clash_with=" . urlencode($clash_with));
        exit();
    } else {
        mysqli_query($conn, "INSERT INTO hospitals (name, timing, days, start_t, end_t, status) VALUES ('$name', '$new_timing', '$days_str', '$new_start', '$new_end', 'active')");
        header("Location: manage_clinics.php?tab=hosp&msg=added");
        exit();
    }
}


if(isset($_POST['update_hosp'])) {
    $id = mysqli_real_escape_string($conn, $_POST['id']);
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $start_time = $_POST['start_time']; 
    $end_time = $_POST['end_time'];    
    $full_timing = $start_time . " - " . $end_time;
    $days_str = isset($_POST['days']) ? implode(', ', $_POST['days']) : 'None';

    if ($start_time >= $end_time) {
        header("Location: manage_clinics.php?tab=hosp&msg=invalid_range");
        exit();
    }

    $check_query = mysqli_query($conn, "SELECT * FROM hospitals WHERE status = 'active' AND id != '$id' AND ('$start_time' < end_t) AND ('$end_time' > start_t)");
    $clash_found = false;
    while ($row = mysqli_fetch_assoc($check_query)) {
        if (hasDayClashMobile($days_str, $row['days'])) {
            $clash_found = true;
            $clash_with = $row['name'];
            break;
        }
    }

    if ($clash_found) {
        header("Location: manage_clinics.php?tab=hosp&msg=clash&clash_with=" . urlencode($clash_with));
        exit();
    } else {
        mysqli_query($conn, "UPDATE hospitals SET name='$name', timing='$full_timing', days='$days_str', start_t='$start_time', end_t='$end_time' WHERE id='$id'");
        header("Location: manage_clinics.php?tab=hosp&msg=updated");
        exit();
    }
}


if(isset($_POST['add_proc'])) {
    $name = mysqli_real_escape_string($conn, $_POST['procedure_name']);
    
    $check_proc = mysqli_query($conn, "SELECT * FROM procedures WHERE procedure_name = '$name'");
    if(mysqli_num_rows($check_proc) > 0) {
        header("Location: manage_clinics.php?tab=proc&msg=duplicate");
        exit();
    } else {
        mysqli_query($conn, "INSERT INTO procedures (procedure_name) VALUES ('$name')");
        header("Location: manage_clinics.php?tab=proc&msg=added");
        exit();
    }
}


if(isset($_GET['del_hosp'])) {
    $id = mysqli_real_escape_string($conn, $_GET['del_hosp']);
    mysqli_query($conn, "UPDATE hospitals SET status = 'inactive' WHERE id = '$id'");
    header("Location: manage_clinics.php?tab=hosp&msg=deleted");
    exit();
}

if(isset($_GET['del_proc'])) {
    $id = mysqli_real_escape_string($conn, $_GET['del_proc']);
    mysqli_query($conn, "DELETE FROM procedures WHERE id = '$id'");
    header("Location: manage_clinics.php?tab=proc&msg=deleted");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <?php include('meta_icons.php'); ?>
    <title>Settings</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        :root { --sidebar-bg: #0f172a; --bg-light: #f1f5f9; --primary: #2563eb; }
        body { background-color: var(--bg-light); font-family: 'Inter', sans-serif; font-size: 13px; color: #1e293b; }
        
        /* Main content takes full width for mobile version */
        .main-content { padding: 15px; padding-bottom: 100px; }
        
        .nav-pills-custom { display: flex; gap: 10px; margin-bottom: 20px; }
        .nav-pills-custom .nav-link { flex: 1; background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 12px; text-align: center; color: #64748b; font-weight: 700; text-transform: uppercase; font-size: 11px; }
        .nav-pills-custom .nav-link.active { background: var(--primary) !important; color: #fff !important; box-shadow: 0 4px 12px rgba(37, 99, 235, 0.2); }
        .card-box { background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); }
    </style>
</head>
<body>

<div class="main-content">
    <ul class="nav nav-pills nav-pills-custom">
        <li class="nav-item" style="flex: 1;">
            <button class="nav-link w-100 <?php echo ($active_tab == 'hosp') ? 'active' : ''; ?>" data-bs-toggle="pill" data-bs-target="#hosp-content">
                <i class="bi bi-hospital"></i> Hospitals
            </button>
        </li>
        <li class="nav-item" style="flex: 1;">
            <button class="nav-link w-100 <?php echo ($active_tab == 'proc') ? 'active' : ''; ?>" data-bs-toggle="pill" data-bs-target="#proc-content">
                <i class="bi bi-list-check"></i> Procedures
            </button>
        </li>
    </ul>

    <?php if(isset($_GET['msg'])): ?>
    <div class="mb-3">
        <?php if($_GET['msg'] == 'updated'): ?>
            <div class="alert alert-primary border-0 shadow-sm" style="border-radius: 10px;">Updated successfully!</div>
        <?php elseif($_GET['msg'] == 'clash'): ?>
            <div class="alert alert-danger border-0 shadow-sm" style="border-radius: 10px;">
                <i class="bi bi-exclamation-triangle-fill me-2"></i> 
                <span>Timing Clash with <b><?php echo htmlspecialchars($_GET['clash_with'] ?? 'Another Slot'); ?></b></span>
            </div>
        <?php elseif($_GET['msg'] == 'invalid_range'): ?>
            <div class="alert alert-warning border-0 shadow-sm" style="border-radius: 10px;">
                <i class="bi bi-clock me-2"></i> Start time must be before End time.
            </div>
        <?php elseif($_GET['msg'] == 'duplicate'): ?>
            <div class="alert alert-warning border-0 shadow-sm" style="border-radius: 10px;">Procedure already exists!</div>
        <?php elseif($_GET['msg'] == 'added'): ?>
            <div class="alert alert-success border-0 shadow-sm" style="border-radius: 10px;">Added successfully!</div>
        <?php elseif($_GET['msg'] == 'deleted'): ?>
            <div class="alert alert-info border-0 shadow-sm" style="border-radius: 10px;">Removed successfully!</div>
        <?php endif; ?>
    </div>
<?php endif; ?>

    <div class="tab-content">
        <div class="tab-pane fade <?php echo ($active_tab == 'hosp') ? 'show active' : ''; ?>" id="hosp-content">
            <div class="card-box p-4 mb-3">
                <form method="POST" class="row g-2">
                    <div class="col-12"><input type="text" name="name" class="form-control" placeholder="Hospital Name" required></div>
                    <div class="col-6"><label class="small text-muted fw-bold">START</label><input type="time" name="start_time" class="form-control" required></div>
                    <div class="col-6"><label class="small text-muted fw-bold">END</label><input type="time" name="end_time" class="form-control" required></div>
                    <div class="col-12 mt-2">
                        <label class="small text-muted fw-bold d-block mb-1">DAYS</label>
                        <?php $days_list = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun']; 
                        foreach($days_list as $d): ?>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" name="days[]" value="<?php echo $d; ?>" id="m_chk<?php echo $d; ?>" checked>
                                <label class="form-check-label" for="m_chk<?php echo $d; ?>" style="font-size: 10px;"><?php echo $d; ?></label>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="col-12 mt-3"><button type="submit" name="add_hosp" class="btn btn-primary w-100">Add Hospital</button></div>
                </form>
            </div>

            <div class="card-box overflow-hidden">
                <div class="list-group list-group-flush">
                    <?php
                    $resH = mysqli_query($conn, "SELECT * FROM hospitals WHERE status = 'active' ORDER BY start_t ASC");
                    while($row = mysqli_fetch_assoc($resH)) {
                        $display = date("h:i A", strtotime($row['start_t'])) . " - " . date("h:i A", strtotime($row['end_t']));
                        ?>
                        <div class="list-group-item d-flex justify-content-between align-items-center py-3">
                            <div>
                                <div class="fw-bold"><?php echo $row['name']; ?></div>
                                <div class="small text-primary"><?php echo $display; ?></div>
                                <div class="text-muted" style="font-size: 10px;"><?php echo $row['days']; ?></div>
                            </div>
                            <div class="d-flex">
                                <button class="btn btn-light btn-sm me-2 text-primary" data-bs-toggle="modal" data-bs-target="#editMob<?php echo $row['id']; ?>"><i class="bi bi-pencil-square"></i></button>
                                <a href="manage_clinics.php?tab=hosp&del_hosp=<?php echo $row['id']; ?>" class="btn btn-light btn-sm text-danger" onclick="return confirm('Remove this hospital?')"><i class="bi bi-trash3"></i></a>
                            </div>
                        </div>

                        <div class="modal fade" id="editMob<?php echo $row['id']; ?>" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered mx-3">
                                <div class="modal-content border-0 shadow-lg" style="border-radius: 15px;">
                                    <form method="POST">
                                        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                        <div class="modal-header border-0 pb-0">
                                            <h6 class="fw-bold mb-0">Edit Hospital</h6>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body p-4">
                                            <div class="mb-3">
                                                <label class="small fw-bold text-muted">NAME</label>
                                                <input type="text" name="name" class="form-control" value="<?php echo $row['name']; ?>" required>
                                            </div>
                                            <div class="row g-2 mb-3">
                                                <div class="col-6"><label class="small fw-bold text-muted">START</label><input type="time" name="start_time" class="form-control" value="<?php echo $row['start_t']; ?>" required></div>
                                                <div class="col-6"><label class="small fw-bold text-muted">END</label><input type="time" name="end_time" class="form-control" value="<?php echo $row['end_t']; ?>" required></div>
                                            </div>
                                            <div>
                                                <label class="small fw-bold text-muted d-block mb-1">DAYS</label>
                                                <?php $current_days = explode(', ', $row['days']);
                                                foreach($days_list as $d): ?>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check-input" type="checkbox" name="days[]" value="<?php echo $d; ?>" id="em_<?php echo $row['id'].$d; ?>" <?php echo in_array($d, $current_days) ? 'checked' : ''; ?>>
                                                        <label class="form-check-label" for="em_<?php echo $row['id'].$d; ?>" style="font-size: 10px;"><?php echo $d; ?></label>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>
                                        <div class="modal-footer border-0 pt-0">
                                            <button type="submit" name="update_hosp" class="btn btn-primary w-100 py-2" style="border-radius: 10px;">Save Changes</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>

        <div class="tab-pane fade <?php echo ($active_tab == 'proc') ? 'show active' : ''; ?>" id="proc-content">
            <div class="card-box p-4 mb-3">
                <form method="POST" class="row g-2">
                    <div class="col-12"><input type="text" name="procedure_name" class="form-control" placeholder="Procedure Name" required></div>
                    <div class="col-12 mt-2"><button type="submit" name="add_proc" class="btn btn-primary w-100">Save Procedure</button></div>
                </form>
            </div>
            <div class="card-box overflow-hidden">
                <div class="list-group list-group-flush">
                    <?php
                    $resP = mysqli_query($conn, "SELECT * FROM procedures ORDER BY procedure_name ASC");
                    if(mysqli_num_rows($resP) > 0) {
                        while($rowP = mysqli_fetch_assoc($resP)) {
                            echo '<div class="list-group-item d-flex justify-content-between align-items-center py-3">
                                    <span class="fw-semibold">'.$rowP['procedure_name'].'</span>
                                    <a href="manage_clinics.php?tab=proc&del_proc='.$rowP['id'].'" class="text-danger p-2" onclick="return confirm(\'Are you sure you want to delete this procedure?\')"><i class="bi bi-trash3"></i></a>
                                  </div>';
                        }
                    } else {
                        echo '<div class="p-4 text-center text-muted">No procedures found.</div>';
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="mobile-nav-wrapper d-md-none"><?php include('mobile_nav.php'); ?></div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    
    window.onload = function() {
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.has('msg')) {
            const alertElement = document.querySelector('.alert');
            if (alertElement) {
                alertElement.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        }
    };
</script>
</body>
</html>