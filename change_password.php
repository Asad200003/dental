<?php
session_start();
if(!isset($_SESSION['doctor_auth'])){
    header("Location: login.php");
    exit();
}
include('db.php');

$msg = "";

if(isset($_POST['update_pass'])){
    $old_pass = mysqli_real_escape_string($conn, $_POST['old_pass']);
    $new_pass = mysqli_real_escape_string($conn, $_POST['new_pass']);
    $confirm_pass = mysqli_real_escape_string($conn, $_POST['confirm_pass']);

    $check = mysqli_query($conn, "SELECT password FROM users WHERE username='doctor' LIMIT 1");
    $res = mysqli_fetch_assoc($check);

    if($res['password'] !== $old_pass){
        $msg = "<div class='alert alert-danger shadow-sm py-2' style='font-size:12px;'>⚠️ Current password is incorrect!</div>";
    } elseif($new_pass !== $confirm_pass){
        $msg = "<div class='alert alert-warning shadow-sm py-2' style='font-size:12px;'>⚠️ Passwords do not match!</div>";
    } elseif(strlen($new_pass) < 5){
        $msg = "<div class='alert alert-info shadow-sm py-2' style='font-size:12px;'>⚠️ Minimum 5 characters are required.</div>";
    } else {
        $update = mysqli_query($conn, "UPDATE users SET password='$new_pass' WHERE username='doctor'");
        if($update){
            $msg = "<div class='alert alert-success shadow-sm py-2' style='font-size:12px;'>✅ Password updated successfully!</div>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <?php include('meta_icons.php'); ?>
    
    <title>Account Settings</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    
    <style>
        :root { --sidebar-bg: #0f172a; --bg-light: #f1f5f9; --primary: #2563eb; }
        body { background-color: var(--bg-light); font-family: 'Inter', sans-serif; font-size: 13px; color: #1e293b; }
        
        .main-content { margin-left: 240px; padding: 24px; transition: 0.3s; }

        .card { background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
        
        
        .profile-avatar { width: 70px; height: 70px; background: var(--primary); color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 28px; font-weight: 700; margin: 0 auto 10px; box-shadow: 0 4px 12px rgba(37, 99, 235, 0.2); }
        .action-list-item { border: none !important; padding: 15px !important; transition: 0.2s; }
        .action-list-item:active { background-color: #f8fafc; }

        @media (max-width: 768px) {
            .main-content { margin-left: 0; padding: 15px; padding-bottom: 100px; }
            .mobile-hide { display: none !important; }
        }
    </style>
</head>
<body>

<div class="sidebar">
    <?php include('sidebar.php'); ?>
</div>

<div class="main-content">
    
    <div class="mobile-hide d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1 text-dark">Account Settings</h4>
            <p class="text-muted small mb-0">Update your portal security password</p>
        </div>
    </div>

    <div class="d-md-none text-center mb-4 pt-2">
        <div class="profile-avatar">M</div>
        <h4 class="fw-bold text-dark mb-0">Dr. Alpha</h4>
        <p class="text-muted small">Portal Administrator</p>
    </div>

    <div class="row justify-content-center mt-md-5">
        <div class="col-md-6 col-lg-4">
            
            <div class="card p-2 border-0 shadow-sm">
                <div class="card-body">
                    <h6 class="fw-bold mb-3 d-md-none text-muted uppercase" style="font-size: 11px; letter-spacing: 1px;">Security & Password</h6>
                    
                    <?php echo $msg; ?>
                    
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted text-uppercase">Current Password</label>
                            <input type="password" name="old_pass" class="form-control bg-light border-0" placeholder="Old password" required>
                        </div>

                        <hr class="my-4 text-muted" style="opacity: 0.1;">

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted text-uppercase">New Password</label>
                            <input type="password" name="new_pass" class="form-control bg-light border-0" placeholder="New password" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label small fw-bold text-muted text-uppercase">Confirm New Password</label>
                            <input type="password" name="confirm_pass" class="form-control bg-light border-0" placeholder="Confirm password" required>
                        </div>

                        <div class="d-grid">
                            <button type="submit" name="update_pass" class="btn btn-primary fw-bold py-2 shadow-sm" style="background-color: var(--primary); border:none; border-radius: 8px;">
                                Save New Password
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="d-md-none mt-4">
                <p class="text-muted small fw-bold text-uppercase px-2 mb-2" style="font-size: 10px; letter-spacing: 1px;">Session Management</p>
                <div class="card border-0 shadow-sm overflow-hidden">
                    <div class="list-group list-group-flush">
                        <a href="logout.php" class="list-group-item list-group-item-action action-list-item d-flex align-items-center text-danger">
                            <i class="bi bi-box-arrow-right me-3 fs-5"></i>
                            <span class="fw-bold">Sign Out from Portal</span>
                            <i class="bi bi-chevron-right ms-auto text-muted" style="font-size: 10px;"></i>
                        </a>
                    </div>
                </div>
                
                <div class="text-center mt-4 text-muted">
                    <p class="mb-0" style="font-size: 10px; opacity: 0.6;">App Version 2.0.4 • Secured SSL</p>
                </div>
            </div>

        </div>
    </div>
</div>

<div class="d-md-none">
    <?php include('mobile_nav.php'); ?>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>