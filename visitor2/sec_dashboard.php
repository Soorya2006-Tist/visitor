<?php
session_start();
if(!isset($_SESSION['role']) || $_SESSION['role']!="security"){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Security Dashboard</title>
<style>
body{
margin:0;
font-family:Segoe UI;
height:100vh;
display:flex;
justify-content:center;
align-items:center;
background:linear-gradient(135deg,#0f172a,#1e293b);
color:white;
}

.card{
background:#1f2937;
padding:40px;
border-radius:15px;
width:350px;
text-align:center;
box-shadow:0 0 25px rgba(0,0,0,0.6);
}

a{
display:block;
background:#3b82f6;
color:white;
text-decoration:none;
padding:12px;
margin:10px 0;
border-radius:8px;
}

a:hover{
background:#2563eb;
}
</style>
</head>

<body>

<div class="card">
<h2>Security Panel</h2>

<a href="addVisitor.php">Add Visitor</a>
<a href="addVisit.php">Set Visit</a>
<a href="viewVisitors.php">View & Update Visitors</a>
<a href="logout.php">Logout</a>

</div>

</body>
</html>