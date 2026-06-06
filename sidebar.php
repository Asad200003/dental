<?php 
    
    $current_page = basename($_SERVER['PHP_SELF']); 
?>

<style>
    /* --- SIDEBAR IDENTICAL CSS --- */
    .sidebar { 
        background: #0f172a !important; /* --sidebar-bg */
        color: #fff; 
        min-height: 100vh; 
        width: 240px; 
        position: fixed; 
        left: 0; 
        top: 0; 
        z-index: 1000; 
        padding: 1rem !important;
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
    }

    /* Dr. Alpha Text Style */
    .sidebar-brand-text {
        font-weight: 700 !important;
        color: #fff !important;
        padding: 0.5rem 0.5rem;
        margin-bottom: 1.5rem;
        font-family: 'Inter', sans-serif;
    }

    /* Navigation Links */
    .sidebar .nav-link { 
        color: #94a3b8 !important; 
        font-weight: 500; 
        padding: 12px 16px !important; 
        border-radius: 8px !important; 
        margin-bottom: 4px; 
        transition: 0.3s; 
        text-decoration: none; 
        display: flex;
        align-items: center;
        font-size: 13px;
        font-family: 'Inter', sans-serif;
    }

    /* Icon spacing */
    .sidebar .nav-link i {
        margin-right: 0.5rem;
        font-size: 1.1rem;
    }

    /* Hover State */
    .sidebar .nav-link:hover { 
        background: #1e293b !important; 
        color: #fff !important; 
    }

    /* Active State - Exactly like Dashboard */
    .sidebar .nav-link.active { 
        background: #2563eb !important; /* --primary */
        color: #fff !important; 
    }

    /* Logout Link */
    .sidebar .nav-link.text-danger {
        color: #f87171 !important;
        margin-top: 1rem;
    }
    
    .sidebar .nav-link.text-danger:hover {
        background: rgba(248, 113, 113, 0.1) !important;
    }

    /* Hide sidebar on mobile (Same as your main page logic) */
    @media (max-width: 767px) {
        .sidebar { display: none !important; }
    }
</style>

<div class="sidebar">
    <div class="sidebar-brand-text">
        <h6 class="mb-0 fw-bold">Dr. Alpha</h6>
    </div>

    <nav class="nav flex-column">
        <a class="nav-link <?php echo ($current_page == 'index.php' || $current_page == 'desktop_dashboard.php' || $current_page == '') ? 'active' : ''; ?>" href="./">
            <i class="bi bi-grid-1x2"></i> Dashboard
        </a>

        <a class="nav-link <?php echo ($current_page == 'add_appointment.php') ? 'active' : ''; ?>" href="add_appointment">
            <i class="bi bi-plus-circle"></i> New Appointment
        </a>

        <a class="nav-link <?php echo ($current_page == 'manage_procedures.php') ? 'active' : ''; ?>" href="manage_procedures">
            <i class="bi bi-gear"></i> Procedures
        </a>

        <a class="nav-link <?php echo ($current_page == 'hospitals.php') ? 'active' : ''; ?>" href="hospitals">
            <i class="bi bi-hospital"></i> Manage Hospitals
        </a>
        
        <a class="nav-link <?php echo ($current_page == 'lab_samples.php') ? 'active' : ''; ?>" href="lab_samples">
            <i class="bi bi-box-seam-fill"></i> Lab Samples
        </a>

        <a class="nav-link <?php echo ($current_page == 'message.php') ? 'active' : ''; ?>" href="message">
            <i class="bi bi-chat-left-text"></i> Message Template
        </a>

        <a class="nav-link <?php echo ($current_page == 'summary.php') ? 'active' : ''; ?>" href="summary">
            <i class="bi bi-bar-chart"></i> Summary
        </a>
        <a class="nav-link <?php echo ($current_page == 'patient_history.php') ? 'active' : ''; ?>" href="patient_history">
    <i class="bi bi-journal-medical"></i> Patient Record
</a>
        <a class="nav-link <?php echo ($current_page == 'change_password.php') ? 'active' : ''; ?>" href="change_password">
            <i class="bi bi-person-lock"></i> Account Settings
        </a>

        <a class="nav-link text-danger" href="logout.php">
            <i class="bi bi-box-arrow-right"></i> Logout
        </a>
    </nav>
</div>