<?php

include("../config/db.php");

session_start();

$email = $_SESSION['email'];

$result = mysqli_query(
$conn,
"SELECT * FROM students WHERE email='$email'"
);

$student = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>

<html>

<head>

<title>My Profile</title>

<style>

body{
font-family:Poppins;
background:#0f172a;
color:white;
padding:40px;
}

.card{

max-width:500px;

margin:auto;

padding:30px;

background:#1e293b;

border-radius:12px;

}

h2{
margin-bottom:20px;
}

p{
margin:12px 0;
font-size:18px;
}

</style>

</head>

<body>

<div class="card">

<h2>My Profile</h2>

<p><b>Name:</b> <?php echo $student['name']; ?></p>

<p><b>Email:</b> <?php echo $student['email']; ?></p>

<p><b>Course:</b> <?php echo $student['course']; ?></p>

<p><b>Semester:</b> <?php echo $student['semester']; ?></p>

</div>

</body>

</html>