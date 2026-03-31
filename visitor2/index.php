<!DOCTYPE html>
<html>
<head>
<title>Visitor Management System</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Segoe UI, sans-serif;
}

body{
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:linear-gradient(135deg,#0f172a,#1e293b,#020617);
}

.container{
    text-align:center;
    background:rgba(255,255,255,0.08);
    backdrop-filter:blur(15px);
    padding:50px;
    border-radius:20px;
    box-shadow:0 20px 40px rgba(0,0,0,0.5);
    width:350px;
    animation:fadeIn 1s ease;
}

h1{
    color:#e5e7eb;
    margin-bottom:30px;
    font-size:28px;
}

.btn{
    display:block;
    width:100%;
    padding:14px;
    margin:12px 0;
    background:#2563eb;
    color:white;
    text-decoration:none;
    border-radius:10px;
    font-size:16px;
    transition:all 0.3s ease;
}

.btn:hover{
    background:#1d4ed8;
    transform:translateY(-2px);
}

@keyframes fadeIn{
    from{opacity:0; transform:translateY(20px);}
    to{opacity:1; transform:translateY(0);}
}
</style>

</head>

<body>

<div class="container">

<h1>Visitor Management</h1>

<button onclick="location.href='security_login.php'">Security Login</button>
<button onclick="location.href='login.php'">Admin Login</button>

</div>

</body>
</html>
