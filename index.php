<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if(!isset($_SESSION['doctor_auth'])){
    header("Location: login.php");
    exit();
}

include('db.php');

if (!isset($conn) && isset($con)) { $conn = $con; }

date_default_timezone_set('Asia/Karachi');


$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$hosp_filter = isset($_GET['hosp']) ? mysqli_real_escape_string($conn, $_GET['hosp']) : '';
$date_filter = isset($_GET['date_f']) ? mysqli_real_escape_string($conn, $_GET['date_f']) : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    
    <?php include('meta_icons.php'); ?>
    
    <title>Dashboard</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        body { background-color: #f8f9fa; font-family: 'Inter', sans-serif; }
        
       
        .modal-content { border-radius: 15px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        
        @media print {
            body * { visibility: hidden; }
            #printableSlip, #printableSlip * { visibility: visible; }
            #printableSlip { position: fixed; left: 0; top: 0; width: 100%; border: none !important; }
        }
    </style>
</head>
<body>

<?php

include('desktop_dashboard.php');
?>

<div class="modal fade" id="appModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" id="modalContent">
            </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    const globalModal = new bootstrap.Modal(document.getElementById('appModal'));

    
    function openAddModal() {
        $('#modalContent').html('<div class="text-center p-5"><div class="spinner-border text-primary"></div></div>');
        globalModal.show();
        $.get('get_add_form.php', function(data) {
            $('#modalContent').html(data);
        });
    }

    
    function openEditModal(id) {
        $('#modalContent').html('<div class="text-center p-5"><div class="spinner-border text-primary"></div></div>');
        globalModal.show();
        $.get('get_edit_form.php?id=' + id, function(data) {
            $('#modalContent').html(data);
        });
    }

    
    function fetchSlots(hospId) {
        let date = $('#a_date').val();
        if(!hospId) return;
        $('#t_selector').html('<option>Loading...</option>');
        $.get('get_slots.php', { hosp_id: hospId, date: date }, function(res) {
            $('#t_selector').html(res);
        });
    }

   
    $(document).on('click', '#finalSaveBtn', function(e) {
        e.preventDefault();
        let form = $('#addAppForm');
        if(!form[0].checkValidity()) { form[0].reportValidity(); return; }

        let btn = $(this);
        let hName = $('#h_selector option:selected').text();
        btn.prop('disabled', true).text('Saving...');

        $.post('add_logic.php', form.serialize() + '&save=1', function(res) {
            if(res.trim() === 'success') {
                $('#formContainer').addClass('d-none');
                $('#slipPreview').removeClass('d-none');
                $('#slipHospitalTitle').text(hName);
                $('#slipData').html(`
                    <div class="d-flex justify-content-between mb-1"><span>Patient:</span> <b>${$('#p_name').val()}</b></div>
                    <div class="d-flex justify-content-between mb-1"><span>Date:</span> <span>${$('#a_date').val()}</span></div>
                    <div class="d-flex justify-content-between mb-1"><span>Procedure:</span> <span>${$('#p_proc').val()}</span></div>
                    <hr>
                    <div class="d-flex justify-content-between fs-5"><b>Total:</b> <b>Rs. ${$('#p_price').val()}</b></div>
                `);
            } else {
                alert(res);
                btn.prop('disabled', false).text('Save Appointment');
            }
        });
    });

    
    $(document).on('click', '#finalUpdateBtn', function(e) {
        e.preventDefault();
        let form = $('#editAppForm');
        $.post('update_logic.php', form.serialize(), function(res) {
            if(res.trim() === 'success') {
                location.reload();
            } else {
                alert(res);
            }
        });
    });

   
    function deleteDirect(id) {
        if(confirm('Are you sure you want to delete?')) {
            $.post('delete_appointment.php', { id: id }, function(res) {
                if(res.trim() === 'success') {
                    
                    $('#row_' + id + ', #mob_row_' + id).fadeOut();
                   
                    if(typeof filterData === "function") filterData();
                }
            });
        }
    }

    
    function markComplete(id) {
        $.post('update_status.php', { id: id, status: 'Completed' }, function(res) {
            if(res.trim() === 'success') {
                location.reload();
            }
        });
    }

    $(document).on('input', '.num-only', function() {
        this.value = this.value.replace(/[^0-9]/g, '');
    });
</script>

</body>
</html>