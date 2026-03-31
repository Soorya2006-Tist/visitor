<?php
include 'db.php';

$id = $_GET['visitor_id'];

$q = mysqli_query($conn, "SELECT visit_status FROM visit WHERE visit_id='$id'");
$row = mysqli_fetch_assoc($q);

$current = $row['visit_status'];

$newStatus = ($current == 'IN') ? 'OUT' : 'IN';

mysqli_query($conn, "UPDATE visit SET visit_status='$newStatus' WHERE visit_id='$id'");

header("Location: updateStatus.php");
exit();
?>