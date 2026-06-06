<?php
include('db.php');
$q = isset($_GET['q']) ? mysqli_real_escape_string($conn, $_GET['q']) : '';

if(empty($q)) {
    $sql = "SELECT * FROM (
                SELECT a.appointment_date as r_date, a.patient_name, a.phone_number as display_phone, h.name as location, a.procedure_name as details, a.price 
                FROM appointments a JOIN hospitals h ON a.hospital_id = h.id
                UNION ALL
                SELECT ls.sent_date as r_date, ls.patient_name, ls.patient_phone as display_phone, ls.lab_name as location, CONCAT('Lab: ', ls.sample_details) as details, ls.cost as price 
                FROM lab_samples ls
            ) as combined 
            ORDER BY r_date DESC LIMIT 50";
} else {
    // Logic: Unhi records ko dikhao jinka phone match ho raha hai search se milne wale phone se, 
    // LEKIN sirf wahi records dikhao jin ke NAAM mein search term (john) mojood ho.
    $sql = "SELECT * FROM (
                SELECT a.appointment_date as r_date, a.patient_name, a.phone_number as display_phone, h.name as location, a.procedure_name as details, a.price 
                FROM appointments a JOIN hospitals h ON a.hospital_id = h.id
                UNION ALL
                SELECT ls.sent_date as r_date, ls.patient_name, ls.patient_phone as display_phone, ls.lab_name as location, CONCAT('Lab: ', ls.sample_details) as details, ls.cost as price 
                FROM lab_samples ls
            ) as combined 
            WHERE display_phone IN (
                SELECT phone_number FROM appointments WHERE patient_name LIKE '%$q%' OR phone_number LIKE '%$q%'
                UNION
                SELECT patient_phone FROM lab_samples WHERE patient_name LIKE '%$q%' OR patient_phone LIKE '%$q%'
            )
            AND (patient_name LIKE '%$q%' OR display_phone LIKE '%$q%') -- Ye 'eeee' ko filter kar dega
            ORDER BY r_date DESC";
}

$res = mysqli_query($conn, $sql);

if (!$res) { die("Query Failed: " . mysqli_error($conn)); }

if(mysqli_num_rows($res) > 0) {
    while($row = mysqli_fetch_assoc($res)) {
        echo '<tr>
                <td class="ps-4 fw-bold text-dark">'.date('d M Y', strtotime($row['r_date'])).'</td>
                <td>
                    <div class="fw-semibold text-dark">'.$row['patient_name'].'</div>
                    <div class="text-muted small">'.$row['display_phone'].'</div>
                </td>
                <td>'.$row['location'].'</td>
                <td>'.$row['details'].'</td>
                <td class="text-end pe-4 fw-bold text-dark">Rs. '.number_format($row['price']).'</td>
              </tr>';
    }
} else {
    echo '<tr><td colspan="6" class="text-center py-5 text-muted">No records found.</td></tr>';
}
?>