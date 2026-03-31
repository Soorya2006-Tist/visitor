<?php
session_start();

if(!isset($_SESSION['role'])){
    header("Location: login.php");
    exit();
}

if($_SESSION['role']=="admin"){
    $backPage="dashboard.php";
}else{
    $backPage="sec_dashboard.php";
}
?>
<?php
include "db.php";

// counts
$total = $conn->query("SELECT COUNT(*) c FROM visit")->fetch_assoc()['c'];
$inside = $conn->query("SELECT COUNT(*) c FROM visit WHERE visit_status='IN'")->fetch_assoc()['c'];
$outside = $conn->query("SELECT COUNT(*) c FROM visit WHERE visit_status='OUT'")->fetch_assoc()['c'];

if(isset($_GET['search_id']) && $_GET['search_id']!=""){
    $id = $_GET['search_id'];
    $result = $conn->query("SELECT * FROM visitor WHERE visitor_id='$id'");
}else{
    $result = $conn->query("SELECT * FROM visitor");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>All Visitors</title>

<style>

body{
    margin:0;
    font-family:Segoe UI;
    background:linear-gradient(135deg,#0f172a,#1e293b,#020617);
    color:white;
}

.wrapper{
    display:flex;
    justify-content:center;
    align-items:center;
    min-height:100vh;
}

.container{
    width:95%;
    max-width:1100px;
    background:#0f172a;
    padding:30px;
    border-radius:12px;
    box-shadow:0 0 25px rgba(0,0,0,0.6);
}

h1{
    text-align:center;
    margin-bottom:25px;
}

.stats{
    display:flex;
    gap:20px;
    justify-content:center;
    margin-bottom:25px;
}

.stat{
    background:#1e293b;
    padding:15px 25px;
    border-radius:10px;
    text-align:center;
    min-width:160px;
}

.stat h3{
    margin:0;
    font-size:16px;
    color:#94a3b8;
}

.stat p{
    margin:5px 0 0;
    font-size:28px;
    font-weight:bold;
    color:#3b82f6;
}

/* table */

table{
    width:100%;
    border-collapse:collapse;
    margin-top:10px;
}

th{
    background:#1e40af;
    padding:12px;
}

td{
    background:#1f2937;
    padding:10px;
    text-align:center;
}

tr:nth-child(even) td{
    background:#111827;
}

tr:hover td{
    background:#374151;
}

/* button */

.btn{
    margin-top:20px;
    padding:12px 25px;
    background:#ef4444;
    border:none;
    border-radius:6px;
    color:white;
    cursor:pointer;
    font-size:15px;
    display:block;
}

.btn:hover{
    background:#dc2626;
}

.center{
    text-align:center;
}
.update-btn{
    background:#2d4db7;
    color:white;
    border:none;
    padding:8px 18px;
    border-radius:8px;
    font-weight:bold;
}
.update-btn:hover{
    background:#1f3c9e;
}

</style>
</head>

<body>

<div class="wrapper">
<div class="container">

<h1>All Visitors</h1>

<div class="stats">
<div class="stat">
<h3>Total Visits</h3>
<p><?= $total ?></p>
</div>

<div class="stat">
<h3>Visitors Inside</h3>
<p><?= $inside ?></p>
</div>

<div class="stat">
<h3>Visitors Out</h3>
<p><?= $outside ?></p>
</div>
</div>
<form method="GET" style="margin-bottom:20px;text-align:center;">
    <input type="number" name="search_id" placeholder="Search Visitor ID"
        style="padding:10px;width:220px;border-radius:8px;border:none;">
        
    <button type="submit"
        style="padding:10px 18px;border:none;border-radius:8px;background:#3b82f6;color:white;cursor:pointer;">
        Search
    </button>

    <a href="viewVisitors.php">
        <button type="button"
            style="padding:10px 18px;border:none;border-radius:8px;background:#ef4444;color:white;cursor:pointer;">
            Reset
        </button>
    </a>
</form>

<table>
<tr>
<th>ID</th>
<th>Name</th>
<th>Phone</th>
<th>ID Proof</th>
<th>ID Number</th>
<th>Organization</th>
<th>Action</th>
</tr>

<?php while($row=$result->fetch_assoc()): ?>
<tr>
<td><?= $row['visitor_id'] ?></td>
<td><?= $row['visitor_name'] ?></td>
<td><?= $row['phone'] ?></td>
<td><?= $row['id_proof_type'] ?></td>
<td><?= $row['id_proof_number'] ?></td>
<td><?= $row['organization'] ?></td>
<td>
   <a href="updateVisitor.php?id=<?php echo $row['visitor_id']; ?>">
    <button class="update-btn">Update</button>
</a>
</td>
</tr>
<?php endwhile; ?>

</table>

<div class="center">
<a href="<?php echo $backPage; ?>">
    <button class="btn">Back</button>
</a>
</div>

</div>
</div>

</body>
</html>