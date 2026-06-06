<?php
session_start();
if(!isset($_SESSION['doctor_auth'])){
    header("Location: login.php");
    exit();
}
include('db.php');
date_default_timezone_set('Asia/Karachi');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <?php include('meta_icons.php'); ?>
    
    <title>Manage Hospitals</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
   
    <style>
        :root { --bg-light: #f1f5f9; --primary: #2563eb; }
        body { background-color: var(--bg-light); font-family: 'Inter', sans-serif; font-size: 13px; color: #1e293b; }
        
        /* Main Layout Adjustment */
        .main-content { margin-left: 240px; padding: 24px; transition: 0.3s; }
        
        /* Hospital Management Specific Styles */
        .card-box { background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); }
        .table-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
        .table thead th { background: #f8fafc; font-size: 11px; font-weight: 700; text-transform: uppercase; color: #64748b; padding: 16px; letter-spacing: 0.5px; }
        .form-label { font-weight: 700; font-size: 11px; color: #64748b; text-transform: uppercase; margin-bottom: 8px; letter-spacing: 0.5px; }
        .form-control { border-radius: 8px; border: 1px solid #e2e8f0; height: 42px; font-size: 13px; }
        .time-badge { background: #f0fdf4; color: #166534; border: 1px solid #bbf7d0; padding: 6px 12px; border-radius: 6px; font-weight: 600; font-size: 12px; }
        .btn-primary { background: var(--primary); border: none; padding: 10px 20px; border-radius: 8px; font-weight: 600; font-size: 13px; }
        .delete-btn { color: #94a3b8; padding: 8px; border-radius: 8px; transition: 0.3s; }
        .delete-btn:hover { background: #fef2f2; color: #ef4444; }
        .edit-btn { color: #94a3b8; padding: 8px; border-radius: 8px; transition: 0.3s; cursor: pointer; }
        .edit-btn:hover { background: #f1f5f9; color: var(--primary); }
        .day-check { font-size: 11px; font-weight: 600; color: #475569; }

        @media (max-width: 768px) {
            .main-content { margin-left: 0; padding: 15px; padding-bottom: 100px; }
            .desktop-only { display: none !important; }
            .mobile-hide-text { display: none !important; }
        }
    </style>
</head>
<body>

<div class="sidebar no-print">
    <?php include('sidebar.php'); ?>
</div>

<div class="main-content">
    <div class="mobile-hide-text mb-4">
        <h4 class="fw-bold mb-1 text-dark">Hospitals & Timings</h4>
        <p class="text-muted small mb-0">Manage clinic locations and practice days.</p>
    </div>

    <?php if(isset($_GET['msg'])): ?>
        <div class="mb-4">
            <?php if($_GET['msg'] == 'added'): ?>
                <div class="alert alert-success border-0 shadow-sm p-3" style="border-radius: 12px;"><i class="bi bi-check-circle-fill me-2"></i> Hospital added!</div>
            <?php elseif($_GET['msg'] == 'updated'): ?>
                <div class="alert alert-primary border-0 shadow-sm p-3" style="border-radius: 12px;"><i class="bi bi-check-circle-fill me-2"></i> Record updated!</div>
            <?php elseif($_GET['msg'] == 'deleted'): ?>
                <div class="alert alert-info border-0 shadow-sm p-3" style="border-radius: 12px;"><i class="bi bi-info-circle-fill me-2"></i> Hospital removed.</div>
            
            <?php elseif($_GET['msg'] == 'clash'): ?>
                <div class="alert alert-danger border-0 shadow-sm p-3" style="border-radius: 12px;">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i> 
                    <strong>Timing Clash!</strong> This slot overlaps with <b><?php echo htmlspecialchars($_GET['clash_with']); ?></b> on the same day.
                </div>
            <?php elseif($_GET['msg'] == 'invalid_range'): ?>
                <div class="alert alert-warning border-0 shadow-sm p-3" style="border-radius: 12px;">
                    <i class="bi bi-clock-history me-2"></i> Start time must be earlier than End time.
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <div class="card-box p-4 mb-4">
        <h6 class="fw-bold text-muted mb-3 text-uppercase" style="font-size: 11px; letter-spacing: 0.5px;">Add New Hospital Slot</h6>
        <form action="hosp_logic.php" method="POST">
            <div class="row g-3">
                <div class="col-md-4 col-12">
                    <label class="form-label">Hospital Name</label>
                    <input type="text" name="name" class="form-control" placeholder="Hospital Name" required>
                </div>
                <div class="col-md-3 col-6">
                    <label class="form-label">Start Time</label>
                    <input type="time" name="start_time" class="form-control" required>
                </div>
                <div class="col-md-3 col-6">
                    <label class="form-label">End Time</label>
                    <input type="time" name="end_time" class="form-control" required>
                </div>
                <div class="col-md-2 col-12 d-flex align-items-end">
                    <button type="submit" name="add_hosp" class="btn btn-primary w-100 shadow-sm">Add Hospital</button>
                </div>
                <div class="col-12 mt-2">
                    <label class="form-label d-block">Available Days</label>
                    <?php $days = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun']; 
                    foreach($days as $d): ?>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" name="days[]" value="<?php echo $d; ?>" id="chk<?php echo $d; ?>" checked>
                            <label class="form-check-label day-check" for="chk<?php echo $d; ?>"><?php echo $d; ?></label>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </form>
    </div>

    <div class="table-card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead>
                    <tr>
                        <th class="ps-4">Hospital & Days</th>
                        <th class="desktop-only">Time Slot</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $res = mysqli_query($conn, "SELECT * FROM hospitals WHERE status = 'active' ORDER BY timing ASC");
                    while($row = mysqli_fetch_assoc($res)) {
                        $timing_parts = explode(' - ', $row['timing']);
                        $display_time = (count($timing_parts) == 2) ? date("h:i A", strtotime($timing_parts[0])) . " - " . date("h:i A", strtotime($timing_parts[1])) : $row['timing'];
                    ?>
                    <tr>
                        <td class="ps-4">
                            <div class="fw-bold text-dark" style="font-size: 14px;"><?php echo $row['name']; ?></div>
                            <div class="text-muted" style="font-size: 11px;"><i class="bi bi-calendar-event me-1"></i><?php echo $row['days']; ?></div>
                            <div class="d-md-none mt-1">
                                <span class="text-primary fw-medium" style="font-size: 11px;"><i class="bi bi-clock me-1"></i><?php echo $display_time; ?></span>
                            </div>
                        </td>
                        <td class="desktop-only">
                            <span class="time-badge"><i class="bi bi-clock me-1"></i> <?php echo $display_time; ?></span>
                        </td>
                        <td class="text-center">
                            <a class="edit-btn text-decoration-none me-2" data-bs-toggle="modal" data-bs-target="#editModal<?php echo $row['id']; ?>">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                            <a href="hosp_logic.php?delete=<?php echo $row['id']; ?>" class="delete-btn text-decoration-none" onclick="return confirm('Remove this hospital?')">
                                <i class="bi bi-trash3-fill"></i>
                            </a>
                        </td>
                    </tr>

                    <div class="modal fade" id="editModal<?php echo $row['id']; ?>" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content border-0 shadow-lg" style="border-radius: 15px;">
                                <form action="hosp_logic.php" method="POST">
                                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                    <div class="modal-header border-0 pb-0">
                                        <h6 class="fw-bold mb-0">Edit Hospital Timing</h6>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body p-4">
                                        <div class="mb-3">
                                            <label class="form-label">Hospital Name</label>
                                            <input type="text" name="name" class="form-control" value="<?php echo $row['name']; ?>" required>
                                        </div>
                                        <div class="row g-2 mb-3">
                                            <div class="col-6">
                                                <label class="form-label">Start Time</label>
                                                <input type="time" name="start_time" class="form-control" value="<?php echo $row['start_t']; ?>" required>
                                            </div>
                                            <div class="col-6">
                                                <label class="form-label">End Time</label>
                                                <input type="time" name="end_time" class="form-control" value="<?php echo $row['end_t']; ?>" required>
                                            </div>
                                        </div>
                                        <div>
                                            <label class="form-label d-block">Update Days</label>
                                            <?php 
                                            $current_days = explode(', ', $row['days']);
                                            foreach($days as $d): ?>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="checkbox" name="days[]" value="<?php echo $d; ?>" id="edit<?php echo $row['id'].$d; ?>" <?php echo in_array($d, $current_days) ? 'checked' : ''; ?>>
                                                    <label class="form-check-label day-check" for="edit<?php echo $row['id'].$d; ?>"><?php echo $d; ?></label>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                    <div class="modal-footer border-0 pt-0">
                                        <button type="submit" name="update_hosp" class="btn btn-primary w-100">Save Changes</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="mobile-nav-wrapper d-md-none">
    <?php include('mobile_nav.php'); ?>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>