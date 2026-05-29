<?php

include("../config/db.php");

session_start();

if(isset($_POST['login']))
{

$email = $_POST['email'];
$password = $_POST['password'];

$query = "SELECT * FROM users 
WHERE email='$email' 
AND password='$password'";

$result = mysqli_query($conn,$query);

$user = mysqli_fetch_assoc($result);

if($user)
{

$_SESSION['email'] = $user['email'];

$_SESSION['role'] = $user['role'];

if($user['role']=="admin")
{
header("Location:../admin/dashboard.php");
}

elseif($user['role']=="faculty")
{
header("Location:../faculty/faculty_dashboard.php");
}

elseif($user['role']=="student")
{
header("Location:../students/student_dashboard.php");
}

}
else
{

$error = "Invalid Email or Password";

}

}

?>

<!DOCTYPE html>

<html>

<head>

<title>CMD ERP PORTAL</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;600&display=swap" rel="stylesheet">

<style>

*{

margin:0;
padding:0;
box-sizing:border-box;
font-family:Poppins;

}

body{

height:100vh;

display:flex;

justify-content:center;

align-items:center;

background:
linear-gradient(120deg,#020617,#0f172a,#1e3a8a);

overflow:hidden;

}

/* glow background */

.glow{

position:absolute;

width:350px;
height:350px;

background:#2563eb;

filter:blur(120px);

opacity:0.2;

}

/* login card */

.card{

width:330px;

padding:35px;

border-radius:16px;

background:

rgba(255,255,255,0.05);

backdrop-filter:blur(14px);

box-shadow:

0 0 40px rgba(0,0,0,0.6);

color:white;

text-align:center;

z-index:1;

}

/* title */

.portal{

font-size:13px;

color:#94a3b8;

margin-bottom:6px;

}

.card h2{

margin-bottom:20px;

background:

linear-gradient(90deg,#38bdf8,#6366f1);

-webkit-background-clip:text;

-webkit-text-fill-color:transparent;

}

/* input */

input{

width:100%;

padding:12px;

margin:10px 0;

border:none;

border-radius:8px;

background:

rgba(255,255,255,0.08);

color:white;

outline:none;

}

/* button */

button{

width:100%;

padding:12px;

margin-top:10px;

border:none;

border-radius:8px;

background:

linear-gradient(90deg,#2563eb,#4f46e5);

color:white;

font-weight:600;

cursor:pointer;

transition:0.3s;

}

button:hover{

transform:scale(1.05);

box-shadow:

0 0 10px rgba(59,130,246,0.7);

}

/* error */

.error{

color:#f87171;

margin-bottom:10px;

font-size:14px;

}

.role-info{

font-size:12px;

color:#94a3b8;

margin-top:10px;

}

</style>

</head>

<body>

<div class="glow"></div>

<div class="card">

<div class="portal">

CMD ERP PORTAL

</div>

<h2>Login</h2>

<?php

if(isset($error))
echo "<div class='error'>$error</div>";

?>

<form method="POST">

<input

type="email"

name="email"

placeholder="Enter Email"

required

>

<input

type="password"

name="password"

placeholder="Enter Password"

required

>

<button name="login">

Login

</button>

</form>

<div class="role-info">

Admin / Faculty / Student access

</div>

</div>

</body>

</html>