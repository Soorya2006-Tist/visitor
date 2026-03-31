<?php
session_start();
include 'db.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

/* Handle Status Update */
if (isset($_GET['toggle'])) {
    $visit_id = $_GET['toggle'];

    mysqli_query($conn, "
        UPDATE Visit
        SET visit_status = 
            CASE 
                WHEN visit_status = 'IN' THEN 'OUT'
                ELSE 'IN'
            END
        WHERE visit_id = $visit_id
    ");

    header("Location: viewVisits.php");
    exit;
}

/* Fetch Visits */
$sql = "SELECT Visit.visit_id, Visitor.visitor_name, Host.host_name,
               Visit.visit_date, Visit.visit_status
        FROM Visit
        JOIN Visitor ON Visit.visitor_id = Visitor.visitor_id
        JOIN Host ON Visit.host_id = Host.host_id";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Visit Status</title>
    <link rel="stylesheet" href="css/style.css">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<h1>Update Visit Status</h1>

<table border="1" width="90%" align="center" cellpadding="10">
<tr>
    <th>ID</th>
    <th>Visitor</th>
    <th>Host</th>
    <th>Date</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<?php while ($row = mysqli_fetch_assoc($result)) { ?>
<tr>
    <td><?php echo $row['visit_id']; ?></td>
    <td><?php echo $row['visitor_name']; ?></td>
    <td><?php echo $row['host_name']; ?></td>
    <td><?php echo $row['visit_date']; ?></td>

    <td>
        <?php if ($row['visit_status'] == 'IN') { ?>
            <span style="color:green; font-weight:bold;">IN</span>
        <?php } else { ?>
            <span style="color:red; font-weight:bold;">OUT</span>
        <?php } ?>
    </td>

    <td>
        <a href="viewVisits.php?toggle=<?php echo $row['visit_id']; ?>">
            <button>
                <i class="fa fa-sync-alt"></i> Toggle
            </button>
        </a>
    </td>
</tr>
<?php } ?>

</table>

<br>
<div style="text-align:center;">
    <a href="dashboard.php">⬅ Back to Dashboard</a>
</div>

</body>
</html>