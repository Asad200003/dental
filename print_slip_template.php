<div id="printableSlip">
    <div class="full-hr"></div>

    <div style="text-align: center;">
        <h2 id="slipHospitalTitle" style="margin:0; text-transform: uppercase; font-weight: bold; letter-spacing: 1px;"></h2>
        <h4 style="margin:3px 0;">Dr. Alpha</h4>
    </div>

    <div class="full-hr"></div>
    
    <table style="width: 100%; border-collapse: collapse; margin-top: 12px; font-size: 15px; line-height: 1.25;">
        <tr>
            <td style="padding: 6px 0; font-weight: bold; white-space: nowrap; width: 1%;">Patient Name:</td>
            <td id="s_name" style="text-transform: uppercase; padding-left: 10px;"></td>

            <td style="padding: 6px 0; font-weight: bold; white-space: nowrap; width: 1%; padding-left: 40px;">Phone:</td>
            <td id="s_phone" style="padding-left: 10px;"></td>
        </tr>

        <tr>
            <td style="padding: 6px 0; font-weight: bold; white-space: nowrap; width: 1%;">Age:</td>
            <td id="s_age" style="padding-left: 10px;"></td>

            <td style="padding: 6px 0; font-weight: bold; white-space: nowrap; width: 1%; padding-left: 40px;">Gender:</td>
            <td id="s_gender" style="padding-left: 10px;"></td>
        </tr>

        <tr>
            <td style="padding: 6px 0; font-weight: bold; white-space: nowrap; width: 1%;">Appt. Date:</td>
            <td id="s_date" style="padding-left: 10px;"></td>

            <td style="padding: 6px 0; font-weight: bold; white-space: nowrap; width: 1%; padding-left: 40px;">Appt. Time:</td>
            <td id="s_time" style="padding-left: 10px;"></td>
        </tr>

        <tr>
            <td style="padding: 6px 0; font-weight: bold; white-space: nowrap; width: 1%;">Procedure:</td>
            <td colspan="3" id="s_proc" style="padding-left: 10px;"></td>
        </tr>

        <tr>
            <td style="padding: 10px 0; font-size: 17px; font-weight: bold; white-space: nowrap; width: 1%;">PRICE:</td>
            <td colspan="3" id="s_price" style="font-size: 18px; font-weight: bold; padding-left: 10px;"></td>
        </tr>
    </table>

    <div class="full-hr" style="margin-top: 18px;"></div>

    <div style="text-align: center;">
        <p style="font-weight: bold; margin: 0;">Thank you for your visit!</p>
        <p style="font-size: 11px; margin: 4px 0 0 0;">Generated: <?php echo date('d-M-Y h:i A'); ?></p>
        <p style="font-size: 10px; margin: 2px 0 0 0;">For development: 0300000000</p>
    </div>

    <div class="full-hr" style="margin-top: 8px;"></div>
</div>

<style>
#printableSlip { display: none; }

@media print {
    @page { margin: 0; size: A4; }

    html, body { 
        height: 100%; 
        overflow: hidden !important; 
        margin: 0 !important; 
        font-family: Arial, Helvetica, sans-serif;
    }

    body * { visibility: hidden !important; }

    #printableSlip, 
    #printableSlip * { visibility: visible !important; }

    #printableSlip {
        display: block !important;
        position: fixed;
        top: 0; 
        left: 0;
        width: 100% !important;

        /* Half A4 - compact */
        height: 50vh !important;
        padding: 14px 30px !important;

        background: white !important;
        box-sizing: border-box;
    }

    .full-hr { 
        border-top: 2px solid #000; 
        width: 100%; 
        margin: 5px 0; 
        display: block; 
    }

    table {
        margin-top: 8px !important;
        font-size: 14.5px !important;
        line-height: 1.2 !important;
    }
}
</style>