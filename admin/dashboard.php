<?php
include("../config/db.php");

$student_count = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM students"))['total'];

$faculty_count = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM faculty"))['total'];

$course_count = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM courses"))['total'];

$attendance_count = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM attendance"))['total'];

$result_count = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM results"))['total'];

?>

<!DOCTYPE html>

<html>

<head>

<title>ERP PORTAL</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;600&display=swap" rel="stylesheet">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Poppins;
}

body{

display:flex;
background:linear-gradient(120deg,#020617,#0f172a,#1e3a8a);
color:white;

}

/* sidebar */

.sidebar{

width:250px;
height:100vh;
background:linear-gradient(180deg,#020617,#020617,#0f172a);
padding:20px;
position:fixed;
border-right:1px solid rgba(255,255,255,0.05);

}

.logo{

font-size:20px;
font-weight:600;
margin-bottom:40px;
text-align:center;

background:linear-gradient(90deg,#38bdf8,#6366f1);
-webkit-background-clip:text;
-webkit-text-fill-color:transparent;

}

.sidebar a{

display:block;
color:#94a3b8;
padding:12px;
margin:8px 0;
text-decoration:none;
border-radius:8px;
transition:0.3s;

}

.sidebar a:hover{

background:#1e293b;
color:white;
transform:translateX(6px);

}

/* main */

.main{

margin-left:250px;
width:100%;
padding:40px;

}

/* header */

.header{

margin-bottom:30px;

}

.header h1{

font-size:28px;

background:linear-gradient(90deg,#38bdf8,#6366f1);
-webkit-background-clip:text;
-webkit-text-fill-color:transparent;

}

/* cards */

.cards{

display:grid;
grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
gap:20px;

}

.card{

padding:25px;
border-radius:14px;

background:rgba(255,255,255,0.05);

backdrop-filter:blur(10px);

box-shadow:0 0 25px rgba(0,0,0,0.3);

transition:0.3s;

}

.card:hover{

transform:translateY(-8px);
box-shadow:0 0 30px rgba(59,130,246,0.3);

}

.card h2{

font-size:32px;
color:#38bdf8;

}

.card p{

color:#cbd5f5;
margin-top:5px;

}

/* quick buttons */

.quick{

margin-top:40px;

}

.quick a{

display:inline-block;
margin:8px;
padding:12px 18px;
border-radius:8px;

background:linear-gradient(90deg,#2563eb,#4f46e5);

color:white;

text-decoration:none;

transition:0.3s;

}

.quick a:hover{

transform:scale(1.05);

}

/* glow effect */

.glow{

position:absolute;
width:350px;
height:350px;
background:#2563eb;
filter:blur(120px);
opacity:0.15;
top:20%;
left:40%;

}

</style>

</head>

<body>

<div class="glow"></div>

<div class="sidebar">

<div class="logo">

CMD ERP PORTAL

</div>

<a href="#">Dashboard</a>

<a href="../students/add_student.php">Add Student</a>

<a href="../students/view_students.php">View Students</a>

<a href="../faculty/add_faculty.php">Add Faculty</a>

<a href="../faculty/view_faculty.php">View Faculty</a>

<a href="../courses/add_course.php">Add Course</a>

<a href="../courses/view_courses.php">View Courses</a>

<a href="../attendance/add_attendance.php">Attendance</a>

<a href="../results/add_result.php">Add Result</a>

<a href="../results/view_results.php">View Results</a>

<a href="../auth/login.php">Logout</a>

</div>

<div class="main">

<div class="header">

<h1>System Dashboard</h1>

</div>

<div class="cards">

<div class="card">

<h2><?php echo $student_count; ?></h2>

<p>Total Students</p>

</div>

<div class="card">

<h2><?php echo $faculty_count; ?></h2>

<p>Total Faculty</p>

</div>

<div class="card">

<h2><?php echo $course_count; ?></h2>

<p>Total Courses</p>

</div>

<div class="card">

<h2><?php echo $attendance_count; ?></h2>

<p>Attendance Records</p>

</div>

<div class="card">

<h2><?php echo $result_count; ?></h2>

<p>Results Stored</p>

</div>

</div>

<div class="quick">

<h2>Quick Actions</h2>

<a href="../students/add_student.php">Add Student</a>

<a href="../faculty/add_faculty.php">Add Faculty</a>

<a href="../courses/add_course.php">Add Course</a>

<a href="../attendance/add_attendance.php">Mark Attendance</a>

<a href="../results/add_result.php">Add Result</a>

</div>

</div>

</body>

</html>