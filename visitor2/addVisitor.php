<?php
include "db.php";
?>

<?php
$back = "sec_dashboard.php"; // default

if (isset($_GET['from']) && $_GET['from'] == "dashboard") {
    $back = "dashboard.php";
}
?>

<?php
if (isset($_POST['save'])) {
    $name = $_POST['visitor_name'];
    $phone = $_POST['phone'];
    $proofType = $_POST['id_proof_type'];
    $proofNo = $_POST['id_proof_number'];
    $org = $_POST['organization'];
    $check = mysqli_query($conn, "SELECT * FROM visitor WHERE id_proof_number='$proofNo'");

    if(mysqli_num_rows($check) > 0){
        echo "<script>
                alert('ID Proof Number already exists!');
                window.location='addVisitor.php';
              </script>";
        exit();
    }

    mysqli_query($conn, "INSERT INTO Visitor 
        (visitor_name, phone, id_proof_type, id_proof_number, organization)
        VALUES ('$name', '$phone', '$proofType', '$proofNo', '$org')");
        echo "<script>
            alert('Visitor Added Successfully');
            window.location='addVisitor.php';
          </script>";
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Visitor</title>
    <link rel="stylesheet" href="css/style.css">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
body{
    margin:0;
    font-family: Arial, sans-serif;
    background: linear-gradient(135deg,#0f172a,#1e3a8a,#6366f1);
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
}

.form-box{
    background:#0f172a;
    padding:40px;
    border-radius:18px;
    width:400px;
    box-shadow:0 0 40px rgba(37, 29, 29, 0.6);
    text-align:center;
}


.form-box h2{
    color:#60a5fa;
    margin-bottom:25px;
}

.form-box input{
    width:100%;
    padding:14px;
    margin:10px 0;
    border:none;
    border-radius:10px;
    background:#1e293b;
    color:white;
    font-size:15px;
}


.save-btn{
    background:linear-gradient(45deg,#2563eb,#3b82f6);
    color:white;
    border:none;
    padding:12px 25px;
    border-radius:10px;
    font-size:16px;
    cursor:pointer;
}

.back-btn{
    background:#ef4444;
    color:white;
    border:none;
    padding:12px 25px;
    border-radius:10px;
    font-size:16px;
    margin-left:10px;
    cursor:pointer;
}

.save-btn:hover{opacity:0.9;}
.back-btn:hover{opacity:0.9;}
/* INPUT & SELECT DESIGN */
input, select, textarea {
    width: 100%;
    padding: 12px;
    margin-top: 10px;
    border-radius: 10px;
    border: none;
    outline: none;
    color: #ffffff !important;   /* WHITE TEXT */
    font-size: 15px;
}

/* When typing (force white text) */
/* KEEP BOX DARK ALWAYS */
input, select, textarea{
    background:#1e293b !important;
    color:#ffffff !important;
}

/* when typing */
input:focus, select:focus, textarea:focus{
    background:#1e293b !important;
    color:#ffffff !important;
}

/* placeholder */
input::placeholder{
    color:#94a3b8;
}

/* 🔥 MOST IMPORTANT — stop white autofill */
input:-webkit-autofill,
input:-webkit-autofill:hover,
input:-webkit-autofill:focus{
    -webkit-text-fill-color:#ffffff !important;
    -webkit-box-shadow:0 0 0px 1000px #1e293b inset !important;
    transition:background-color 5000s ease-in-out 0s;
}

/* Placeholder color */
input::placeholder,
textarea::placeholder {
    color: #94a3b8;
}

/* VERY IMPORTANT — Fix Chrome autofill turning text black */
input:-webkit-autofill,
input:-webkit-autofill:focus {
    -webkit-text-fill-color: #ffffff !important;
    transition: background-color 5000s ease-in-out 0s;
}
/* FORCE INPUT TEXT WHITE ALWAYS */
input, select, textarea {
    color: #ffffff !important;
    -webkit-text-fill-color: #ffffff !important;
}

/* when typing */
input:focus, select:focus, textarea:focus {
    color: #ffffff !important;
    -webkit-text-fill-color: #ffffff !important;
}

/* placeholder */
input::placeholder,
textarea::placeholder{
    color:#94a3b8;
}

/* chrome autofill fix (most important) */
input:-webkit-autofill,
input:-webkit-autofill:hover,
input:-webkit-autofill:focus,
textarea:-webkit-autofill,
select:-webkit-autofill{
    -webkit-text-fill-color:#ffffff !important;
    transition: background-color 5000s ease-in-out 0s;
}
</style>



</head>
<body>

<div class="form-box">

    <h1><i class="fa fa-user-plus"></i> Add Visitor</h1>

    <form method="POST">

      <input type="text" name="visitor_name" placeholder="Visitor Name" class="modern-input" required>
<input type="text" name="phone" placeholder="Phone Number" class="modern-input" required>
<input type="text" name="id_proof_type" placeholder="ID Proof Type" class="modern-input" required>
<input type="text" name="id_proof_number" placeholder="ID Proof Number" class="modern-input" required>
<input type="text" name="organization" placeholder="Organization" class="modern-input" required>

<div class="button-group">
    <button type="submit" name="save" class="btn-save">
        Save Visitor
    </button>

    <a href="<?php echo $back; ?>" class="btn-back">Back</a>
</div>


    </form>

</div>

</body>
</html>