<?php
session_start();
if(!isset($_SESSION['doctor_auth'])){
    header("Location: login.php");
    exit();
}
include('db.php');
date_default_timezone_set('Asia/Karachi'); 

if(isset($_POST['add_proc'])) {
    $name = mysqli_real_escape_string($conn, $_POST['procedure_name']);
    if(!empty($name)) {
        mysqli_query($conn, "INSERT INTO procedures (procedure_name) VALUES ('$name')");
        header("Location: manage_procedures.php?msg=added");
        exit();
    }
}

if(isset($_GET['del'])) {
    $id = mysqli_real_escape_string($conn, $_GET['del']);
    mysqli_query($conn, "DELETE FROM procedures WHERE id = '$id'");
    header("Location: manage_procedures.php?msg=deleted");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    
    <?php include('meta_icons.php'); ?>
    <title>Manage Procedures</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
   
    <style>
        :root { --bg-light: #f1f5f9; --primary: #2563eb; }
        body { background-color: var(--bg-light); font-family: 'Inter', sans-serif; font-size: 13px; color: #1e293b; }
       
        /* Main Layout Adjustment */
        .main-content { margin-left: 240px; padding: 24px; transition: 0.3s; }
       
        /* Professional Cards */
        .card { background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); overflow: hidden; }
        .card-header { background: #f8fafc; border-bottom: 1px solid #e2e8f0; padding: 16px; }
        .card-header h6 { font-size: 11px; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 0; }
       
        /* Form Controls */
        .form-control { border-radius: 8px; border: 1px solid #e2e8f0; height: 42px; font-size: 13px; transition: 0.3s; }
        .form-control:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1); }
       
        .btn-primary { background: var(--primary); border: none; border-radius: 8px; font-weight: 600; padding: 10px 20px; transition: 0.3s; }
        .btn-primary:hover { background: #1d4ed8; transform: translateY(-1px); }
       
        .list-group-item { padding: 16px; border-bottom: 1px solid #f1f5f9; transition: 0.2s; }
        .list-group-item:hover { background-color: #f8fafc; }
       
        .delete-btn { color: #94a3b8; padding: 8px; border-radius: 8px; transition: 0.3s; border: 1px solid transparent; }
        .delete-btn:hover { background: #fef2f2; color: #ef4444; border-color: #fecaca; }

        @media (max-width: 768px) {
            .main-content { margin-left: 0; padding: 15px; padding-bottom: 100px; }
            .mobile-hide-text { display: none !important; }
            .card { margin-bottom: 15px; }
        }
    </style>
</head>
<body>

<div class="sidebar no-print">
    <?php include('sidebar.php'); ?>
</div>

<div class="main-content">
    <div class="mobile-hide-text mb-4">
        <h4 class="fw-bold mb-1 text-dark">Procedure Settings</h4>
        <p class="text-muted small mb-0">Update and manage your clinical procedures list</p>
    </div>

    <div class="row g-4">
        <div class="col-md-5">
            <div class="card p-4">
                <h6 class="fw-bold text-muted mb-3 text-uppercase" style="font-size: 11px; letter-spacing: 0.5px;">Add New Procedure</h6>
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">PROCEDURE NAME</label>
                        <input type="text" name="procedure_name" class="form-control" placeholder="e.g. Scaling & Polishing" required>
                    </div>
                    <button type="submit" name="add_proc" class="btn btn-primary w-100 shadow-sm">
                        <i class="bi bi-plus-lg me-1"></i> Save Procedure
                    </button>
                </form>
            </div>
        </div>

        <div class="col-md-7">
            <div class="card">
                <div class="card-header">
                    <h6>Existing Procedures</h6>
                </div>
                <div class="list-group list-group-flush">
                    <?php
                    $res = mysqli_query($conn, "SELECT * FROM procedures ORDER BY procedure_name ASC");
                    if(mysqli_num_rows($res) > 0) {
                        while($row = mysqli_fetch_assoc($res)) {
                    ?>
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <span class="fw-semibold text-dark" style="font-size: 14px;"><?php echo $row['procedure_name']; ?></span>
                            </div>
                            <a href="manage_procedures.php?del=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure you want to delete this procedure?')" class="delete-btn text-decoration-none">
                                <i class="bi bi-trash3-fill"></i>
                            </a>
                        </div>
                    <?php
                        }
                    } else {
                        echo '<div class="p-5 text-center text-muted">
                                <i class="bi bi-folder2-open display-6 mb-2 d-block"></i>
                                <span class="small">No procedures added yet.</span>
                              </div>';
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="mobile-nav-wrapper d-md-none">
    <?php include('mobile_nav.php'); ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>