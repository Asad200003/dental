<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
if(!isset($_SESSION['doctor_auth'])){ header("Location: login.php"); exit(); }
include('db.php');


if(isset($_POST['save_template'])){
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $body = mysqli_real_escape_string($conn, $_POST['message_body']);
    $cat = mysqli_real_escape_string($conn, $_POST['category']);
    
    if(!empty($_POST['template_id'])){
        $id = $_POST['template_id'];
        mysqli_query($conn, "UPDATE message_templates SET title='$title', message_body='$body', category='$cat' WHERE id='$id'");
    } else {
        mysqli_query($conn, "INSERT INTO message_templates (title, message_body, category) VALUES ('$title', '$body', '$cat')");
    }
    header("Location: message.php?success=1");
    exit();
}


if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM message_templates WHERE id='$id'");
    header("Location: message.php?deleted=1");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <?php include('meta_icons.php'); ?>
    <title>Manage Message Templates</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        
        body { background-color: #f1f5f9; font-family: 'Inter', sans-serif; font-size: 13px; color: #1e293b; }
.main-content { margin-left: 240px; padding: 24px; transition: 0.3s; min-height: 100vh; }
.card { border: none; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); margin-bottom: 20px; }
.section-title { font-weight: 800; color: #2563eb; border-left: 4px solid #2563eb; padding-left: 10px; margin-bottom: 20px; }
.hint-badge { font-size: 10px; cursor: pointer; }

@media (max-width: 768px) {
    .main-content { 
        margin-left: 0 !important; 
        padding: 15px !important; 
        padding-bottom: 150px !important; 
    }

    /* 1. Header Adjustment: Let the title take full width */
    .d-flex.justify-content-between.align-items-center.mb-4 {
        display: block !important;
    }
    
    /* 2. Transform the 'New Template' button into a Floating Action Button */
    .d-flex.justify-content-between.align-items-center.mb-4 button {
        position: fixed;
        bottom: 90px; /* Right above your mobile nav */
        right: 20px;
        z-index: 1050;
        width: 60px !important;
        height: 60px !important;
        border-radius: 50% !important; /* Circular button */
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 15px rgba(0,0,0,0.3) !important;
        font-size: 0; /* Hide the text 'New Template' */
    }

    /* 3. Show only the plus icon in the floating button */
    .d-flex.justify-content-between.align-items-center.mb-4 button i {
        font-size: 24px !important;
        margin: 0 !important;
    }

    /* 4. Modal Fix: Ensure 'Save' button is visible */
    .modal-footer {
        padding-bottom: 100px !important;
        background: #fff;
    }
    
    .modal-dialog {
        margin: 10px;
    }
}
    </style>
</head>
<body>

<?php include('sidebar.php'); ?>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold text-dark mb-0">WhatsApp Message Templates</h4>
            <p class="text-muted small mb-0">Manage your message automation</p>
        </div>
        <button class="btn btn-primary fw-bold btn-sm shadow-sm" onclick="resetForm()" data-bs-toggle="modal" data-bs-target="#templateModal">
            <i class="bi bi-plus-lg me-1"></i> New Template
        </button>
    </div>
<h5 class="section-title text-primary">1. Dashboard Appointment Templates</h5>
    <div class="row mb-4 g-3">
        <?php 
        $dash_q = mysqli_query($conn, "SELECT * FROM message_templates WHERE category='dashboard' ORDER BY id DESC");
        if(mysqli_num_rows($dash_q) > 0){
            while($t = mysqli_fetch_assoc($dash_q)): ?>
            <div class="col-md-6 col-lg-4">
                <div class="card shadow-sm h-100 mb-0">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h6 class="fw-bold text-primary mb-0"><?php echo $t['title']; ?></h6>
                            <div class="d-flex gap-2">
                                <i class="bi bi-pencil-square text-muted cursor-pointer" onclick='editTemplate(<?php echo json_encode($t); ?>)'></i>
                                <a href="?delete=<?php echo $t['id']; ?>" onclick="return confirm('Delete?')"><i class="bi bi-trash text-danger"></i></a>
                            </div>
                        </div>
                        <p class="text-muted small mb-0" style="white-space: pre-wrap;"><?php echo $t['message_body']; ?></p>
                    </div>
                </div>
            </div>
            <?php endwhile; 
        } else { echo '<div class="col-12"><p class="text-muted">No templates found.</p></div>'; } ?>
    </div>

    <hr class="my-5">

    <h5 class="section-title text-success" style="border-left-color: #10b981;">2. Lab Sample Templates</h5>
    <div class="row g-3">
        <?php 
        $lab_q = mysqli_query($conn, "SELECT * FROM message_templates WHERE category='lab' ORDER BY id DESC");
        if(mysqli_num_rows($lab_q) > 0){
            while($t = mysqli_fetch_assoc($lab_q)): ?>
            <div class="col-md-6 col-lg-4">
                <div class="card shadow-sm h-100 mb-0">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h6 class="fw-bold text-success mb-0"><?php echo $t['title']; ?></h6>
                            <div class="d-flex gap-2">
                                <i class="bi bi-pencil-square text-muted cursor-pointer" onclick='editTemplate(<?php echo json_encode($t); ?>)'></i>
                                <a href="?delete=<?php echo $t['id']; ?>" onclick="return confirm('Delete?')"><i class="bi bi-trash text-danger"></i></a>
                            </div>
                        </div>
                        <p class="text-muted small mb-0" style="white-space: pre-wrap;"><?php echo $t['message_body']; ?></p>
                    </div>
                </div>
            </div>
            <?php endwhile;
        } else { echo '<div class="col-12"><p class="text-muted">No templates found.</p></div>'; } ?>
    </div>
</div>

<div class="modal fade" id="templateModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius:15px;">
            <form method="POST">
                <div class="modal-header border-0">
                    <h5 class="fw-bold mb-0">Manage Template</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="template_id" id="template_id">
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted">Select Portion</label>
                        <select name="category" id="category" class="form-select shadow-none" onchange="updateTagHints()" required>
                            <option value="dashboard">Dashboard (Appointment)</option>
                            <option value="lab">Lab Samples</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted">Template Title</label>
                        <input type="text" name="title" id="title" class="form-control shadow-none" placeholder="e.g. Appointment Reminder" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted">Message Body</label>
                        <textarea name="message_body" id="message_body" class="form-control shadow-none" rows="6" required></textarea>
                    </div>
                    
                    <div class="bg-light p-3 rounded-3">
                        <p class="small fw-bold text-dark mb-2">Available Tags (Click to insert):</p>
                        <div id="tag_container" class="d-flex flex-wrap gap-2"></div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="submit" name="save_template" class="btn btn-primary w-100 fw-bold py-2">Save Template</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="d-md-none no-print"><?php include('mobile_nav.php'); ?></div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const tags = {
        dashboard: ['{patient_name}', '{hospital_name}', '{date}', '{time}', '{price}'],
        lab: ['{patient_name}', '{hospital_name}', '{work_details}', '{units}', '{total_amount}' , '{remaining_amount}', '{paid_amount}' , '{appointment_date}', '{appointment_time}']
    };

    function updateTagHints() {
        const category = document.getElementById('category').value;
        const container = document.getElementById('tag_container');
        let html = '';
        tags[category].forEach(tag => {
            html += `<span class="badge bg-white text-dark border hint-badge" onclick="insertTag('${tag}')">${tag}</span>`;
        });
        container.innerHTML = html;
    }

    function insertTag(tag) {
        let textarea = document.getElementById('message_body');
        textarea.value += tag; 
        textarea.focus();
    }

    function resetForm() {
    $('#template_id, #title, #message_body').val('');
    $('#category').val('dashboard').trigger('change');
}

function editTemplate(data) {
    $('#template_id').val(data.id);
    $('#title').val(data.title);
    $('#message_body').val(data.message_body);
    $('#category').val(data.category);
    updateTagHints();
    bootstrap.Modal.getOrCreateInstance('#templateModal').show();
}

    $(document).ready(function() {
        updateTagHints();
    });
</script>
</body>
</html>