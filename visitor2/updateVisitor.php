<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>
<?php
include 'db.php';

$id = $_GET['id'];

$result = mysqli_query($conn, "SELECT * FROM visitor WHERE visitor_id='$id'");
$row = mysqli_fetch_assoc($result);
?>

<?php
if(isset($_POST['update'])) {

  $visitor_name = $_POST['visitor_name'];
  $phone = $_POST['phone'];
  $id_proof_type = $_POST['id_proof_type'];
  $id_proof_number = $_POST['id_proof_number'];
  $organization = $_POST['organization'];

  mysqli_query($conn, "UPDATE visitor SET 
        visitor_name='$visitor_name',
        phone='$phone',
        id_proof_type='$id_proof_type',
        id_proof_number='$id_proof_number',
        organization='$organization'
        WHERE visitor_id='$id'
  ");

  header("Location: viewVisitors.php");
}
?>
<head>
    <title>Update Visitor</title>
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, sans-serif;
            background: linear-gradient(135deg, #0f172a, #020617);
            color: white;
        }

        .container {
            width: 500px;
            margin: 60px auto;
            background: rgba(15, 23, 42, 0.95);
            padding: 30px;
            border-radius: 14px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.6);
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
            font-size: 26px;
            color: #38bdf8;
        }

        label {
            font-size: 15px;
            display: block;
            margin-bottom: 6px;
            margin-top: 12px;
            color: #cbd5f5;
        }

        input[type="text"] {
            width: 100%;
            padding: 10px;
            border-radius: 8px;
            border: 1px solid #1e293b;
            background: #020617;
            color: white;
            font-size: 15px;
            outline: none;
        }

        input[type="text"]:focus {
            border-color: #38bdf8;
            box-shadow: 0 0 0 1px #38bdf8;
        }

        .btn {
            width: 100%;
            margin-top: 20px;
            padding: 12px;
            border: none;
            border-radius: 10px;
            background: linear-gradient(135deg, #2563eb, #38bdf8);
            color: white;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(56,189,248,0.35);
        }

        .back {
            display: block;
            text-align: center;
            margin-top: 15px;
            color: #94a3b8;
            text-decoration: none;
            font-size: 14px;
        }

        .back:hover {
            color: #38bdf8;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Update Visitor</h2>

    <form method="POST">
        <label>Name</label>
        <input type="text" name="visitor_name" value="<?php echo $row['visitor_name']; ?>">

        <label>Phone</label>
        <input type="text" name="phone" value="<?php echo $row['phone']; ?>">

        <label>ID Proof Type</label>
        <input type="text" name="id_proof_type" value="<?php echo $row['id_proof_type']; ?>">

        <label>ID Proof Number</label>
        <input type="text" name="id_proof_number" value="<?php echo $row['id_proof_number']; ?>">

        <label>Organization</label>
        <input type="text" name="organization" value="<?php echo $row['organization']; ?>">

        <input type="submit" name="update" value="Update Visitor" class="btn">
    </form>

    <a href="viewVisitors.php" class="back">← Back to Visitors</a>
</div>

</body>