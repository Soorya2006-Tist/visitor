<?php
session_start();
if(!isset($_SESSION['role']) || $_SESSION['role']!="admin"){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>

<style>

body {
    margin: 0;
    padding: 0;
    font-family: Arial, Helvetica, sans-serif;

    /* Dark gradient background */
    background: linear-gradient(135deg,#0f172a,#1e293b);

    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
}

/* Main dashboard box */
.dashboard-box {
    background: #111827;
    padding: 50px;
    border-radius: 15px;
    text-align: center;
    width: 420px;

    box-shadow: 0 0 25px rgba(0,0,0,0.6);
}

/* Title */
.dashboard-box h1 {
    color: white;
    margin-bottom: 35px;
}

/* Buttons container */
.menu {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

/* Buttons */
.menu a {
    text-decoration: none;
    padding: 14px;
    border-radius: 8px;

    background: #2563eb;
    color: white;
    font-weight: bold;

    transition: 0.3s;
}

/* Hover */
.menu a:hover {
    background: #1d4ed8;
}

/* Logout button special color */
.logout {
    background: #dc2626 !important;
}

.logout:hover {
    background: #b91c1c !important;
}

</style>
</head>

<body>

<div class="dashboard-box">

<h1>Admin Dashboard</h1>

<div class="menu">

<a href="viewVisitors.php">View Visitors</a>
<a href="viewHost.php">View Hosts</a>
<a href="updateStatus.php">Update Status</a>
<a href="printReport.php">Print Report</a>
<a href="logout.php" class="logout">Logout</a>

</div>

</div>

</body>
</html>