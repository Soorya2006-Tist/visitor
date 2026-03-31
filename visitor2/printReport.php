<?php
include "db.php";

/* Join visitor + visit table */
$query = "
SELECT Visitor.visitor_name,Visitor.phone, Host.host_name,
               Visit.visit_date
        FROM Visit
        JOIN Visitor ON Visit.visitor_id = Visitor.visitor_id
        JOIN Host ON Visit.host_id = Host.host_id";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
<title>Visitor Report</title>

<style>

body{
background:#0f172a;
color:white;
font-family:Arial;
padding:30px;
}

h1{
text-align:center;
margin-bottom:20px;
}

/* table */

table{
width:100%;
border-collapse:collapse;
background:#1e293b;
}

th,td{
padding:12px;
border-bottom:1px solid #334155;
text-align:center;
}

th{
background:#2563eb;
}

/* status colors */

.in{
color:#22c55e;
font-weight:bold;
}

.out{
color:#ef4444;
font-weight:bold;
}

/* print button */

.print-btn{
display:block;
margin:20px auto;
padding:12px 25px;
background:#2563eb;
color:white;
border:none;
border-radius:8px;
cursor:pointer;
font-size:16px;
}

.print-btn:hover{
background:#1d4ed8;
}

/* hide button while printing */

@media print{
.print-btn{
display:none;
}
}

</style>
</head>

<body>

<h1>Visitor Report</h1>

<button class="print-btn" onclick="window.print()">
Print Report
</button>

<table>

<tr>
    <th>SI No</th>
    <th>Visitor</th>
    <th>Host</th>
    <th>Date</th>
    <th>Phone</th>
</tr>
<?php $i = 1; ?>
<?php while ($row = mysqli_fetch_assoc($result)) { ?>
<tr>
    <td><?php echo $i++; ?></td>
    <td><?php echo $row['visitor_name']; ?></td>
    <td><?php echo $row['host_name']; ?></td>
    <td><?php echo $row['visit_date']; ?></td>
    <td><?php echo $row['phone']; ?></td>
</tr>
<?php } ?>



</table>

</body>
</html>