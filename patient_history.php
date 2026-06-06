<?php
session_start();
if(!isset($_SESSION['doctor_auth'])){ header("Location: login.php"); exit(); }
include('db.php');
date_default_timezone_set('Asia/Karachi');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include('meta_icons.php'); ?>
    <title>Patient Master Record</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
    :root { --bg-light: #f1f5f9; }
    body { background-color: var(--bg-light); font-family: 'Inter', sans-serif; font-size: 13px; color: #1e293b; }
    .main-content { margin-left: 240px; padding: 24px; transition: 0.3s; }
    .card { background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); overflow: hidden; }
    
    /* --- SCREEN ONLY TABLE STYLE --- */
    .table thead th { background: #f8fafc; font-size: 11px; font-weight: 600; text-transform: uppercase; color: #64748b; padding: 16px; border-bottom: 1px solid #e2e8f0; }
    
    /* Mobile/Desktop Screen par padding 14px hi rahegi */
    .table td { 
        padding: 14px 16px; 
        border-bottom: 1px solid #f1f5f9; 
        vertical-align: middle;
        color: #1e293b;
    }

    #pdfHeader { display: none; }

    /* --- PRINT ONLY STYLE --- */
    @media print {
        @page { size: auto; margin: 0.5cm; }
        
        /* Mobile ki min-height reset */
        html, body { height: auto !important; min-height: 0 !important; overflow: visible !important; background: white !important; }

        .no-print, .sidebar, .mobile-nav-wrapper, .mobile-bottom-nav, .btn, .card.p-3.mb-4 { 
            display: none !important; 
        }

        .main-content { margin: 0 !important; padding: 0 !important; width: 100% !important; min-height: 0 !important; }
        .card { border: none !important; box-shadow: none !important; margin: 0 !important; }
        #pdfHeader { display: block !important; border-bottom: 2px solid #000; padding-bottom: 8px; margin-bottom: 15px; text-align: center; }

        /* Print mein table ko tight karein taake 2nd page na aaye */
        .table td { 
            padding: 5px 8px !important; /* Sirf print mein tight hoga */
            font-size: 11px !important;
            border-bottom: 1px solid #eee !important;
            color: #000 !important;
            line-height: 1.1 !important;
        }
        .table th { padding: 8px !important; border-bottom: 1px solid #000 !important; color: #000 !important; }
        
        tr { page-break-inside: avoid; }
        .table-responsive { overflow: visible !important; }
    }

    /* --- MOBILE SCREEN ONLY (D-MD-NONE) --- */
    @media (max-width: 768px) { 
        .main-content { 
            margin-left: 0 !important; 
            padding: 15px !important; 
            padding-bottom: 100px !important; /* Bottom nav ke liye space */
            min-height: 100vh; /* Mobile screen par poora page chahiye */
        } 
        .table-responsive { margin-bottom: 20px; }
        
        /* Mobile screen par padding wapsi reset */
        .table td { padding: 12px 10px; font-size: 12px; }
    }
</style>
</head>
<body>

<div class="sidebar no-print"><?php include('sidebar.php'); ?></div>

<div class="main-content">
    
    <div class="d-flex justify-content-between align-items-center mb-4 no-print">
        <h4 class="fw-bold mb-0 text-dark">Patient Record</h4>
        <button onclick="window.print()" class="btn btn-dark btn-sm fw-bold shadow-sm px-3">
            <i class="bi bi-printer me-1"></i> Print Transcript
        </button>
    </div>

    <div class="card p-3 mb-4 no-print border-0 shadow-sm">
        <div class="input-group">
            <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
            <input type="text" id="liveSearch" class="form-control border-start-0" placeholder="Search by name or phone number...">
        </div>
    </div>

    <div id="pdfHeader">
        <h4 class="fw-bold mb-1" style="font-size: 18px;">PATIENT CLINICAL HISTORY REPORT</h4>
        <p class="mb-1" style="letter-spacing:1px; font-size: 14px;">Dr. Mehmood Ur Rehman</p>
        
        <div class="mt-2">
            <small class="text-muted">Generated on: <?php echo date('d-M-Y | h:i A'); ?></small>
        </div>
    </div>

    <div id="masterData" class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="historyTable">
                <thead>
                    <tr>
                        <th class="ps-4">Date & Time</th>
                        <th>Patient & Phone</th>
                        <th>Location</th>
                        <th>Procedure Details</th>
                        <th class="text-end pe-4">Amount</th>
                    </tr>
                </thead>
                <tbody id="resultBody">
                    </tbody>
            </table>
        </div>
    </div>

    <div class="page-number-container">
        <span class="page-count"></span>
    </div>
</div>

<div class="mobile-nav-wrapper no-print d-md-none">
    <?php include('mobile_nav.php'); ?>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    function loadData(query = '') {
        $.get('fetch_patient_master.php', { q: query }, function(data) {
            $('#resultBody').html(data);
        });
    }

    $(document).ready(function() { 
        loadData(); 
    });

    $('#liveSearch').on('keyup', function() {
        let val = $(this).val();
        if(val.length > 2 || val.length == 0) {
            loadData(val);
        }
    });

    // Simple script to handle page numbers in CSS
    window.onbeforeprint = function() {
        // Modern browsers handle page counters via CSS @page
    };
</script>

</body>
</html>