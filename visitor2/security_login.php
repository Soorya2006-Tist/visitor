<?php
session_start();

if(isset($_POST['login'])){
    $user = $_POST['username'];
    $pass = $_POST['password'];

    if($user=="security" && $pass=="123"){
        $_SESSION['role']="security";
        header("Location: security_dashboard.php");
    } else {
        $error="Invalid Security Login!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Security Login</title>
<style>
body{
background:linear-gradient(135deg,#0f172a,#1e293b);
font-family:Segoe UI;
display:flex;
justify-content:center;
align-items:center;
height:100vh;
color:white;
}
.card{
background:#1f2937;
padding:40px;
border-radius:15px;
width:320px;
text-align:center;
box-shadow:0 0 20px rgba(0,0,0,0.5);
}
input{
width:100%;
padding:12px;
margin:10px 0;
border-radius:8px;
border:none;
background:#111827;
color:white;
}
button{
width:100%;
padding:12px;
background:#22c55e;
border:none;
border-radius:8px;
color:white;
font-size:16px;
cursor:pointer;
}
</style>
</head>

<body>
<div class="card">
<h2>Security Login</h2>

<form method="post">
<input type="text" name="username" placeholder="Username" required>
<input type="password" name="password" placeholder="Password" required>
<button name="login">Login</button>
</form>

<?php if(isset($error)) echo $error; ?>
</div>
</body>
</html>