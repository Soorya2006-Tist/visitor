<?php
$back = (isset($_GET['from']) && $_GET['from'] == 'dashboard')
    ? 'dashboard.php'
    : 'index.php';
?>

<?php
$back = "sec_dashboard.php"; // default

if (isset($_GET['from']) && $_GET['from'] == "dashboard") {
    $back = "dashboard.php";
}
?>

<?php
$message = "";
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'db.php';
mysqli_report(MYSQLI_REPORT_OFF);


if (isset($_POST['submit'])) {
    $visitor_id = $_POST['visitor_id'];
    $host_id = $_POST['host_id'];
    $visit_date = $_POST['visit_date'];
    $entry_time = $_POST['entry_time'];
    $purpose = $_POST['purpose'];
        if (empty($visitor_id) || empty($host_id) || empty($visit_date) || empty($entry_time)) {
        die("All fields are required.");
    }

    // Visitor must exist
    $vcheck = mysqli_query($conn, "SELECT visitor_id FROM visitor WHERE visitor_id='$visitor_id'");

if (!$vcheck) {
    die("Visitor check query failed: " . mysqli_error($conn));
}

if (mysqli_num_rows($vcheck) == 0) {
    die("Invalid Visitor ID.");
}

    // Host must exist
    $hcheck = mysqli_query($conn, "SELECT host_id FROM host WHERE host_id='$host_id'");
    if (mysqli_num_rows($hcheck) == 0) {
        die("Invalid Host ID.");
    }

    // Purpose validation
    if (strlen($purpose) < 3) {
        die("Purpose too short.");
    }


    $sql = "INSERT INTO Visit 
            (visitor_id, host_id, visit_date, entry_time, purpose)
            VALUES 
            ($visitor_id, $host_id, '$visit_date', '$entry_time', '$purpose')";

$result = mysqli_query($conn, $sql);

if(!$result){
    $db_error = mysqli_error($conn);

    // if trigger throws message
    if(strpos($db_error, 'already inside') !== false){
        $error = "⚠ Visitor already inside campus!";
    } else {
        $error = $db_error; // other mysql errors
    }
}
else{
    $success = "Visit Added Successfully!";
}

}

?>

<!DOCTYPE html>
<html>
<head>
<title>Add Visit</title>
<link rel="stylesheet" href="css/style.css">

<style>


body{
    margin:0;
    font-family:Segoe UI, sans-serif;
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;

    background: linear-gradient(135deg,#0f172a,#1e293b,#111827);
}

.card{
    width:380px;
    background:rgba(255,255,255,0.05);
    backdrop-filter:blur(10px);
    padding:30px;
    border-radius:15px;
    box-shadow:0 10px 30px rgba(0,0,0,0.5);
    text-align:center;
}

h2{
    color:#60a5fa;
    margin-bottom:25px;
}

input{
    width:100%;
    padding:12px;
    margin:8px 0;
    border:none;
    border-radius:8px;
    background:#1f2937;
    color:white;
    font-size:14px;
}

input::placeholder{
    color:#9ca3af;
}

button{
    width:100%;
    padding:12px;
    margin-top:10px;
    border:none;
    border-radius:8px;
    font-size:15px;
    cursor:pointer;
}

.add{
    background:#2563eb;
    color:white;
}

.add:hover{
    background:#1d4ed8;
}

.back{
    background:#dc2626;
    color:white;
}

.back:hover{
    background:#b91c1c;
}
.btn-back {
    display: inline-block;
    margin-top: 15px;
    padding: 14px 30px;
    background: #e74c3c;
    color: white;
    border-radius: 10px;
    text-decoration: none;
    font-weight: bold;
    text-align: center;
    transition: 0.2s;
}

.btn-back:hover {
    background: #c0392b;
}


</style>
</head>

<body>

<div class="card">
    <h2>Add Visit</h2>

    <!-- SHOW MESSAGE HERE -->
    <?php if(isset($error)){ ?>
    <div style="color:#ff4d4d; text-align:center; margin-bottom:15px; font-weight:bold;">
         <?php echo $error; ?>
    </div>
    <?php } ?>

    <?php if(isset($success)){ ?>
    <div style="color:#00ff88; text-align:center; margin-bottom:15px; font-weight:bold;">
         <?php echo $success; ?>
    </div>
    <?php } ?>
<form method="post">

<input type="number" name="visitor_id" placeholder="Visitor ID" required>
<input type="number" name="host_id" placeholder="Host ID" required>
<input type="date" name="visit_date" required>
<input type="time" name="entry_time" required>
<input type="text" name="purpose" placeholder="Purpose" required>

<div class="btn-group">
   <button type="submit" name="submit" class="add">Add Visit</button>

    <a href="<?php echo $back; ?>" class="btn-back">Back</a>
</div>



</form>


</form>



</div>

</body>
</html>