<?php
session_start();
if(!isset($_SESSION['doctor_auth'])){ header("Location: login.php"); exit(); }
include('db.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Center</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body { background: #f8fafc; font-family: 'Inter', sans-serif; }
        .main-content { padding: 20px; margin-bottom: 80px; } /* bottom margin mobile nav k liye */
        .menu-card {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 15px;
            display: flex;
            align-items: center;
            text-decoration: none;
            color: #1e293b;
            margin-bottom: 12px;
            transition: 0.2s;
            box-shadow: 0 1px 2px rgba(0,0,0,0.05);
        }
        .menu-card:active { transform: scale(0.98); background: #f1f5f9; }
        .icon-box {
            width: 45px;
            height: 45px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            margin-right: 15px;
        }
        .bg-hosp { background: #dbeafe; color: #2563eb; }
        .bg-proc { background: #fef3c7; color: #d97706; }
        .bg-lab { background: #dcfce7; color: #16a34a; }
        .bg-msg { background: #f3e8ff; color: #9333ea; }
        .bg-rec { background: #ffe4e6; color: #e11d48; }
    </style>
</head>
<body>

<div class="main-content container">
    <h4 class="fw-bold mb-4 mt-2">Manage Center</h4>

    <a href="hospitals" class="menu-card">
        <div class="icon-box bg-hosp"><i class="bi bi-hospital"></i></div>
        <div>
            <div class="fw-bold">Manage Hospitals</div>
            <div class="text-muted small">Update clinic & hospital names</div>
        </div>
    </a>

    <a href="manage_procedures" class="menu-card">
        <div class="icon-box bg-proc"><i class="bi bi-gear"></i></div>
        <div>
            <div class="fw-bold">Procedures</div>
            <div class="text-muted small">Edit procedure names & rates</div>
        </div>
    </a>

    <a href="lab_samples" class="menu-card">
        <div class="icon-box bg-lab"><i class="bi bi-box-seam-fill"></i></div>
        <div>
            <div class="fw-bold">Lab Samples</div>
            <div class="text-muted small">Track sent lab tests</div>
        </div>
    </a>

    <a href="message" class="menu-card">
        <div class="icon-box bg-msg"><i class="bi bi-chat-left-text"></i></div>
        <div>
            <div class="fw-bold">Message Template</div>
            <div class="text-muted small">Configure WhatsApp templates</div>
        </div>
    </a>

    <a href="patient_history" class="menu-card">
        <div class="icon-box bg-rec"><i class="bi bi-journal-medical"></i></div>
        <div>
            <div class="fw-bold">Patient Record</div>
            <div class="text-muted small">View full history & transcripts</div>
        </div>
    </a>
</div>

<div class="mobile-nav-wrapper d-md-none">
    <?php include('mobile_nav.php'); ?>
</div>

</body>
</html>