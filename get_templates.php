<?php
include('db.php');

$cat = isset($_GET['category']) ? $_GET['category'] : 'dashboard';
$cat = mysqli_real_escape_string($conn, $cat);

$res = mysqli_query($conn, "SELECT * FROM message_templates WHERE category='$cat' ORDER BY id DESC");
$templates = [];
while($row = mysqli_fetch_assoc($res)) {
    $templates[] = $row;
}
echo json_encode($templates);
?>