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
    
    <title id="dynamicTitle">Add Appointment</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
   
    <style>
        :root { --bg-light: #f1f5f9; --primary: #2563eb; }
        body { background-color: var(--bg-light); font-family: 'Inter', sans-serif; font-size: 13px; color: #1e293b; }
        
        
        .main-content { margin-left: 240px; padding: 24px; transition: 0.3s; }
        
        .card { background: #fff; border: 1px solid #e2e8f0; border-radius: 8px; box-shadow: 0 1px 2px rgba(0,0,0,0.05); }
        .form-control, .form-select { border-radius: 6px; border: 1px solid #e2e8f0; height: 32px; font-size: 12px; padding: 4px 8px; }
        .form-label { margin-bottom: 2px; font-size: 11px; font-weight: 700; color: #64748b; }
        .no-print { display: block; }
        
       
        .flatpickr-day.flatpickr-disabled { color: #e2e8f0 !important; }

        @media (max-width: 768px) {
            .main-content { margin-left: 0; padding: 15px; padding-bottom: 100px; padding-top: 10px; }
            .mobile-hide-text { display: none !important; }
        }
        .suggestion-box {
    position: absolute;
    z-index: 1000;
    width: 100%;
    max-height: 200px;
    overflow-y: auto;
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 6px;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
}
.suggestion-item {
    padding: 8px 12px;
    cursor: pointer;
    border-bottom: 1px solid #f1f5f9;
}
.suggestion-item:hover { background: #f8fafc; color: var(--primary); }
    </style>
</head>
<body>

<div class="sidebar no-print">
    <?php include('sidebar.php'); ?>
</div>

<div class="main-content">
    <div class="mobile-hide-text mb-3 no-print d-flex justify-content-between align-items-center">
        <div>
            <h4 class="fw-bold mb-1 text-dark" style="font-weight:800;">Add New Appointment</h4>
            <p class="text-muted small mb-0">Fill the form to generate appointment slip</p>
        </div>
        <button onclick="window.location.href='desktop_dashboard.php'" class="btn btn-primary px-4 fw-bold shadow-sm" style="border-radius: 10px; height: 42px; display: flex; align-items: center;">
            <i class="bi bi-arrow-left me-2"></i> Dashboard
        </button>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div id="formContainer" class="card p-4 no-print">
                <form id="addAppForm">
                    <div class="mb-2">
                        <label class="form-label small fw-bold text-muted text-uppercase">Hospital Location</label>
                        <select name="hosp_id" class="form-select shadow-sm" id="h_selector" required>
                            <option value="">Select Hospital</option>
                            <?php
                            $h_list = mysqli_query($conn, "SELECT id, name, days FROM hospitals WHERE status = 'active' ORDER BY name ASC");
                            while($h = mysqli_fetch_assoc($h_list)) {
                                echo "<option value='".$h['id']."' data-days='".$h['days']."'>".$h['name']."</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div class="mb-2 position-relative">
    <label class="form-label small fw-bold text-muted text-uppercase">Patient Name</label>
    <input type="text" name="p_name" id="p_name" class="form-control" placeholder="Enter patient name" autocomplete="off" required>
    <div id="suggestionList" class="suggestion-box d-none"></div>
</div>

                    <div class="row g-2">
                        <div class="col-6 mb-2">
                            <label class="form-label small fw-bold text-muted text-uppercase">Age</label>
                            <input type="number" name="p_age" id="p_age" class="form-control" placeholder="Years" required>
                        </div>
                        <div class="col-6 mb-2">
                            <label class="form-label small fw-bold text-muted text-uppercase">Gender</label>
                            <select name="p_gender" id="p_gender" class="form-select" required>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-2">
                        <label class="form-label small fw-bold text-muted text-uppercase">WhatsApp Number</label>
                        <input type="tel" name="p_phone" id="p_phone" class="form-control num-only" placeholder="03001234567" maxlength="11" required inputmode="tel">
                    </div>

                    <div class="row g-2">
                        <div class="col-6 mb-2">
                            <label class="form-label small fw-bold text-muted text-uppercase">Date</label>
                            <input type="text" name="a_date" id="a_date" class="form-control bg-white" placeholder="Select Date" required readonly>
                        </div>
                        <div class="col-6 mb-2">
                            <label class="form-label small fw-bold text-muted text-uppercase">Time Slot</label>
                            <select name="a_time" id="t_selector" class="form-select" required>
                                <option value="">Select</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-2">
                        <label class="form-label small fw-bold text-muted text-uppercase">Procedure</label>
                        <select name="procedure" id="p_proc" class="form-select" required>
                            <option value="">Select Procedure</option>
                            <?php
                            $proc_res = mysqli_query($conn, "SELECT * FROM procedures ORDER BY procedure_name ASC");
                            while($proc = mysqli_fetch_assoc($proc_res)) {
                                echo '<option value="'.$proc['procedure_name'].'">'.$proc['procedure_name'].'</option>';
                            }
                            ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted text-uppercase">Price Rs.</label>
                        <input type="text" name="price" id="p_price" class="form-control num-only" placeholder="e.g. 5000" required inputmode="numeric">
                    </div>

                    <div class="d-grid gap-2">
                        <button type="button" id="finalSaveBtn" class="btn btn-primary py-2 fw-bold shadow-sm">
                            <i class="bi bi-save me-1"></i> Save & Generate Slip
                        </button>
                    </div>
                </form>
            </div>

            <div id="afterSaveOptions" class="card p-4 d-none no-print text-center">
                <i class="bi bi-check-circle-fill text-success mb-3" style="font-size: 3rem;"></i>
                <h5 class="fw-bold">Appointment Saved!</h5>
                <div class="d-grid gap-2 mt-4">
                    <button type="button" class="btn btn-success fw-bold py-2" onclick="sendToWhatsApp()">
                        <i class="bi bi-whatsapp me-1"></i> Send on WhatsApp
                    </button>
                    <button type="button" class="btn btn-primary fw-bold py-2" onclick="window.print()">
                        <i class="bi bi-printer me-1"></i> Print Receipt
                    </button>
                    <button type="button" class="btn btn-light border fw-bold py-2" onclick="location.reload()">
                        <i class="bi bi-plus-circle me-1"></i> New Appointment
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="mobile-nav-wrapper no-print d-md-none">
    <?php include('mobile_nav.php'); ?>
</div>

<?php include('print_slip_template.php'); ?>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

<script>
    
    let datePicker = flatpickr("#a_date", {
        dateFormat: "Y-m-d",
        minDate: "today",
        disableMobile: "true",
        onChange: function(selectedDates, dateStr, instance) {
            fetchSlots($('#h_selector').val());
        }
    });

    
    $('#h_selector').on('change', function() {
        let selectedOption = $(this).find('option:selected');
        let daysStr = selectedOption.data('days') || ""; 
        
        $('#a_date').val('');
        $('#t_selector').html('<option value="">Select</option>');

        if(daysStr !== "") {
            let dayMap = { 
                'sunday': 0, 'sun': 0, 'monday': 1, 'mon': 1, 'tuesday': 2, 'tue': 2,
                'wednesday': 3, 'wed': 3, 'thursday': 4, 'thu': 4, 'friday': 5, 'fri': 5, 'saturday': 6, 'sat': 6 
            };
            
            let allowedDays = daysStr.toLowerCase().split(',').map(d => dayMap[d.trim()]).filter(n => n !== undefined);

            datePicker.set("enable", [
                function(date) {
                    return allowedDays.includes(date.getDay());
                }
            ]);
            
            setTimeout(() => { datePicker.open(); }, 100);
        } else {
            datePicker.set("enable", [ function(date) { return false; } ]);
        }
    });

    function fetchSlots(hospId) {
        let date = $('#a_date').val();
        if(!hospId || !date) return;
        $.get('get_slots.php', { hosp_id: hospId, date: date }, function(res) {
            $('#t_selector').html(res);
        });
    }

    $(document).on('click', '#finalSaveBtn', function(e) {
        e.preventDefault();
        let form = $('#addAppForm');
        if(!form[0].checkValidity()) { form[0].reportValidity(); return; }

        let hName = $('#h_selector option:selected').text();
        let pName = $('#p_name').val();
        $(this).prop('disabled', true).text('Saving...');

        $.post('add_logic.php', form.serialize(), function(res) {
            if(res.trim() === 'success') {
                $('#slipHospitalTitle').text(hName);
                $('#s_name').text(pName);
                $('#s_phone').text($('#p_phone').val());
                $('#s_age').text($('#p_age').val() + " Years");
                $('#s_gender').text($('#p_gender').val());
                $('#s_date').text($('#a_date').val());
                $('#s_time').text($('#t_selector option:selected').text());
                $('#s_proc').text($('#p_proc').val());
                $('#s_price').text("Rs. " + $('#p_price').val());

                document.title = pName.toUpperCase() + "_SLIP";
                $('#formContainer').addClass('d-none');
                $('#afterSaveOptions').removeClass('d-none');
            } else {
                alert(res);
                $('#finalSaveBtn').prop('disabled', false).text('Save & Generate Slip');
            }
        });
    });

    function sendToWhatsApp() {
        let phone = $('#p_phone').val();
        let name = $('#p_name').val().toUpperCase();
        let hosp = $('#h_selector option:selected').text();
        let doctorName = "Dr. Mehmood Ur Rehman"; 
        let date = $('#a_date').val();
        let time = $('#t_selector option:selected').text();
        let price = $('#p_price').val();

        let message = `*APPOINTMENT CONFIRMED*%0A` +
                      `----------------------------%0A` +
                      `*Hospital:* ${hosp}%0A` +
                      `*Doctor:* ${doctorName}%0A` +
                      `*Patient:* ${name}%0A` +
                      `*Date:* ${date}%0A` +
                      `*Time:* ${time}%0A` +
                      `*Price:* Rs. ${price}%0A` +
                      `----------------------------%0A` +
                      `_Please arrive 10 minutes before your scheduled time. Thank you!_`;

        if(phone.startsWith('0')) phone = '92' + phone.substring(1);
        window.open(`https://wa.me/${phone}?text=${message}`, '_blank');
    }

   $('#p_name').on('keyup', function() {
    let query = $(this).val();
    let hospId = $('#h_selector').val();
    
    if (query.length >= 4 && hospId !== "") {
        $.get('get_patient_suggestions.php', { q: query, hosp_id: hospId }, function(data) {
            $('#suggestionList').html(data).removeClass('d-none');
        });
    } else {
        $('#suggestionList').addClass('d-none');
    }
});

$(document).on('click', '.suggestion-item', function() {
    $('#p_name').val($(this).data('name'));
    $('#p_phone').val($(this).data('phone'));
    $('#p_gender').val($(this).data('gender'));
    $('#p_age').val($(this).data('age')); // Bonus: Age bhi fill ho jayegi
    $('#suggestionList').addClass('d-none');
});

// Click bahar ho toh list band ho jaye
$(document).on('click', function(e) {
    if (!$(e.target).closest('#p_name').length) { $('#suggestionList').addClass('d-none'); }
});
</script>
</body>
</html>