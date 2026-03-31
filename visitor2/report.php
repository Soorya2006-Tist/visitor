<?php
session_start();
include 'db.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

$sql = "SELECT Visitor.visitor_name, Host.host_name,
               Visit.visit_date, Visit.visit_status
        FROM Visit
        JOIN Visitor ON Visit.visitor_id = Visitor.visitor_id
        JOIN Host ON Visit.host_id = Host.host_id";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Visitor Report</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body style="background:white; color:black;">

<h2 style="text-align:center;">Visitor Report</h2>

<table border="1" width="80%" align="center" cellpadding="10">
<tr>
    <th>Visitor</th>
    <th>Host</th>
    <th>Date</th>
    <th>Status</th>
</tr>

<?php while ($row = mysqli_fetch_assoc($result)) { ?>
<tr>
    <td><?php echo $row['visitor_name']; ?></td>
    <td><?php echo $row['host_name']; ?></td>
    <td><?php echo $row['visit_date']; ?></td>
    <td><?php echo $row['visit_status']; ?></td>
</tr>
<?php } ?>
</table>

<br>
<div style="text-align:center;">
    <button onclick="window.print()">🖨 Print Report</button>
    <a href="dashboard.php">Back</a>
</div>

</body>
</html>
