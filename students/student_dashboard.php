<?php
session_start();
?>

<!DOCTYPE html>

<html>

<head>

<title>Student Dashboard</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;600&display=swap" rel="stylesheet">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Poppins;
}

body{

background:
linear-gradient(120deg,#020617,#0f172a,#1e3a8a);

min-height:100vh;

display:flex;

color:white;

overflow:hidden;

}

/* sidebar */

.sidebar{

width:240px;
height:100vh;

background:
linear-gradient(180deg,#020617,#020617,#0f172a);

padding:20px;

position:fixed;

border-right:
1px solid rgba(255,255,255,0.08);

}

.logo{

font-size:22px;
font-weight:600;

margin-bottom:40px;

text-align:center;

background:
linear-gradient(90deg,#38bdf8,#6366f1);

-webkit-background-clip:text;
-webkit-text-fill-color:transparent;

}

.sidebar a{

display:block;

padding:12px;

margin:10px 0;

border-radius:10px;

text-decoration:none;

color:#94a3b8;

transition:0.3s;

}

.sidebar a:hover{

background:#1e293b;

color:white;

transform:translateX(6px);

}

/* main */

.main{

margin-left:240px;

width:100%;

padding:40px;

}

/* top */

.top{

display:flex;

justify-content:space-between;

align-items:center;

margin-bottom:30px;

}

.top h1{

font-size:30px;

background:
linear-gradient(90deg,#38bdf8,#6366f1);

-webkit-background-clip:text;
-webkit-text-fill-color:transparent;

}

.profile{

padding:10px 18px;

border-radius:10px;

background:
rgba(255,255,255,0.06);

backdrop-filter:blur(10px);

}

/* cards */

.cards{

display:grid;

grid-template-columns:
repeat(auto-fit,minmax(220px,1fr));

gap:20px;

}

.card{

padding:25px;

border-radius:18px;

background:
rgba(255,255,255,0.05);

backdrop-filter:blur(12px);

box-shadow:
0 0 25px rgba(0,0,0,0.4);

transition:0.3s;

}

.card:hover{

transform:translateY(-8px);

box-shadow:
0 0 30px rgba(59,130,246,0.4);

}

.card h2{

font-size:34px;

color:#38bdf8;

margin-bottom:10px;

}

.card p{

color:#cbd5e1;

}

/* quick section */

.quick{

margin-top:40px;

}

.quick h2{

margin-bottom:20px;

}

.quick a{

display:inline-block;

padding:12px 18px;

margin:8px;

border-radius:10px;

text-decoration:none;

color:white;

background:
linear-gradient(90deg,#2563eb,#4f46e5);

transition:0.3s;

}

.quick a:hover{

transform:scale(1.05);

}

/* glow */

.glow{

position:absolute;

width:350px;
height:350px;

background:#2563eb;

filter:blur(120px);

opacity:0.18;

top:20%;
left:40%;

}

</style>

</head>

<body>

<div class="glow"></div>

<!-- Sidebar -->

<div class="sidebar">

<div class="logo">

STUDENT PANEL

</div>

<a href="#">Dashboard</a>

<a href="my_course.php">My Courses</a>

<a href="view_attendance.php">Attendance</a>

<a href="view_results.php">Results</a>

<a href="profile.php">Profile</a>

<a href="../auth/login.php">

Logout

</a>

</div>

<!-- Main -->

<div class="main">

<div class="top">

<h1>Welcome Student</h1>

<div class="profile">

<?php
echo $_SESSION['email'];
?>

</div>

</div>

<!-- Cards -->

<div class="cards">

<div class="card">

<h2>5</h2>

<p>Registered Courses</p>

</div>

<div class="card">

<h2>92%</h2>

<p>Attendance</p>

</div>

<div class="card">

<h2>8.4</h2>

<p>Current CGPA</p>

</div>

<div class="card">

<h2>12</h2>

<p>Assignments Pending</p>

</div>

</div>

<!-- Quick Actions -->

<div class="quick">

<h2>Quick Access</h2>

<a href="view_attendance.php">View Attendance</a>

<a href="view_results.php">Results</a>

<a href="my_course.php">My Courses</a>

<a href="#">Update Profile</a>

</div>

</div>

</body>

</html>