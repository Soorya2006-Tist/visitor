<?php
$conn = new mysqli("localhost", "root", "", "visitormanagedb");

if ($conn->connect_error) die("Connection failed");

// toggle status if id exists
if (isset($_GET['id'])) {

    $id = intval($_GET['id']);

    $q = $conn->query("SELECT visit_status FROM visit WHERE visitor_id=$id");

    if ($q && $row = $q->fetch_assoc()) {

        $newStatus = ($row['visit_status'] == "IN") ? "OUT" : "IN";

        $conn->query("UPDATE visit SET visit_status='$newStatus' WHERE visitor_id=$id");
    }

    header("Location: updateStatus.php");
    exit;
}

// load visitors
$result = $conn->query("SELECT visitor.visitor_id, visitor.visitor_name, visit.visit_status FROM visitor, visit where visitor.visitor_id=visit.visitor_id");
?>

<!DOCTYPE html>
<html>
<head>
<title>Update Status</title>

<style>
.status-in{
    color:#00ff88;
    font-weight:bold;
    font-size:18px;
}

.status-out{
    color:#ff4d4d;
    font-weight:bold;
    font-size:18px;
}

/* Back button text white */
.back-btn{
    background:#ff4d4d;
    color:white;
    padding:10px 18px;
    border:none;
    border-radius:8px;
    font-weight:bold;
    text-decoration:none;
}

.back-btn:hover{
    background:#ff2b2b;
}
body {
    font-family: Arial;
    background: #0f172a;
    color: white;
}

.container {
    width: 600px;
    margin: 50px auto;
    background: #1e293b;
    padding: 25px;
    border-radius: 12px;
}

table{
    width:100%;
    border-collapse:collapse;
    margin-top:20px;
    text-align:center;   /* center all content */
}

th{
    font-size:18px;
    padding:14px;
    color:#ffffff;
    border-bottom:2px solid #3b82f6;
}

td{
    font-size:17px;
    padding:14px;
    border-bottom:1px solid #444;
    vertical-align:middle;
}

/* Center buttons perfectly */
td form{
    display:inline-block;
    margin:0 3px;
}

/* Status colors */
.in{
    color:#00ff88;
    font-weight:bold;
    font-size:18px;
}

.out{
    color:#ff4d4d;
    font-weight:bold;
    font-size:18px;
}

/* Buttons */
button{
    padding:7px 14px;
    border:none;
    border-radius:6px;
    font-weight:bold;
    cursor:pointer;
}

.toggle-btn{
    background:#2563eb;
    color:white;
}

.delete-btn{
    background:#ef4444;
    color:white;
}
</style>
</head>

<body>

<div class="container">

<h2>Visitor Status</h2>

<table>

<tr>
<th>ID</th>
<th>Name</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php while($row = $result->fetch_assoc()): ?>

<tr>
<td><?= $row['visitor_id'] ?></td>
<td><?= $row['visitor_name'] ?></td>

<td class="<?= strtolower($row['visit_status'])=='in'?'status-in':'status-out' ?>">
<?= $row['visit_status'] ?>
</td>

<td>
    <a href="?id=<?= $row['visitor_id'] ?>">
      <button>Toggle</button>
   </a>

   <a href="deleteVisitor.php?id=<?= $row['visitor_id'] ?>" 
      onclick="return confirm('Are you sure you want to delete this visitor?');">
      <button class="delete-btn">Delete</button>
   </a>
</td>

</tr>

<?php endwhile; ?>

</table>

<br>

<a href="dashboard.php">
<button style="background:#ef4444; color:white; font-weight:bold;">
    Back
</button>
</a>

</div>

</body>
</html>
