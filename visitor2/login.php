<?php
session_start();

if(isset($_POST['login']))
{
    $role = $_POST['role'];
    $password = $_POST['password'];

    // set passwords
    $admin_pass = "admin123";
    $security_pass = "sec123";

    if($role == "admin" && $password == $admin_pass){
        $_SESSION['role'] = "admin";
        header("Location: dashboard.php");
        exit();
    }
    elseif($role == "security" && $password == $security_pass){
        $_SESSION['role'] = "security";
        header("Location: sec_dashboard.php");
        exit();
    }
    else{
        echo "<script>alert('Wrong Password');</script>";
    }
}
?>


<!DOCTYPE html>
<html>
<head>
<title>Login</title>

<style>
body{
margin:0;
font-family:Segoe UI;
height:100vh;
display:flex;
justify-content:center;
align-items:center;
background:linear-gradient(135deg,#0f172a,#1e293b);
}
select, input[type="password"]{
    width: 100%;
    padding: 14px;
    margin: 12px 0;
    border-radius: 10px;
    border: none;
    background: #0f1c2e;
    color: white;
    font-size: 15px;
    box-sizing: border-box;
}
.card{
background:#1f2937;
padding:40px;
border-radius:15px;
width:320px;
text-align:center;
box-shadow:0 0 25px rgba(0,0,0,0.6);
}

h2{color:white;margin-bottom:25px;}

select,input{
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
margin-top:15px;
border:none;
border-radius:8px;
background:#3b82f6;
color:white;
font-size:16px;
cursor:pointer;
}

button:hover{background:#2563eb;}
.login-box{
    width: 320px;   /* or 350px */
}
.error{color:red;margin-top:10px;}
</style>
</head>

<body>

<div class="card">
<h2>VISITOR MANAGEMENT</h2>

<form method="POST">

<select name="role" required>
   <option value="">Select Role</option>
   <option value="admin">Admin</option>
   <option value="security">Security</option>
</select>

<input type="password" name="password" placeholder="Enter Password" required>

<button type="submit" name="login">Login</button>

</form>
</div>

</body>
</html>