<?php
include "db.php";

$result = mysqli_query($conn, "SELECT * FROM host_department_view");
?>

<!DOCTYPE html>
<html>
<head>
<title>All Hosts</title>

<style>

body{
    margin:0;
    font-family:Segoe UI;
    background:linear-gradient(135deg,#0f172a,#1e293b);
    color:white;
}

/* container */
.container{
    width:85%;
    margin:50px auto;
    background:#1f2937;
    padding:30px;
    border-radius:15px;
    box-shadow:0 0 20px rgba(0,0,0,0.5);
}

h1{
    text-align:center;
    color:white;
    margin-top:20px;
    font-size:32px;
}

/* table */
table{
    width: 95%;
    margin: 30px auto;
    border-collapse: collapse;
    background: #1e293b;
    color: white;
    font-size: 18px;
    border-radius: 12px;
    overflow: hidden;
}

th, td{
    padding: 16px 18px;
    text-align: center;   /* CENTER ALIGN ALL */
}

th{
    background: linear-gradient(90deg,#2563eb,#1d4ed8);
    font-size: 20px;
    letter-spacing: 1px;
}

tr{
    border-bottom: 1px solid rgba(255,255,255,0.1);
}

tr:hover{
    background: rgba(59,130,246,0.15);
    transition: 0.3s;
}

/* button */
.back-btn{
    display:block;
    width:250px;
    margin:30px auto 0;
    text-align:center;
    padding:12px;
    background:#ef4444;
    color:white;
    text-decoration:none;
    border-radius:8px;
    font-weight:bold;
}

.back-btn:hover{
    background:#dc2626;
}
td:first-child, th:first-child{
    text-align:center;
    width:80px;
}

</style>
</head>

<body>

<div class="container">

<h1>All Hosts</h1>

<table>

<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Phone</th>
<th>Department</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>
<td><?php echo $row['host_id']; ?></td>
<td><?php echo $row['host_name']; ?></td>
<td><?php echo $row['email']; ?></td>
<td><?php echo $row['phone']; ?></td>
<td><?php echo $row['department_name']; ?></td>
</tr>

<?php } ?>

</table>

<a href="dashboard.php" class="back-btn">← Back to Dashboard</a>

</div>

</body>
</html>
