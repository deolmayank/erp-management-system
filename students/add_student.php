<?php

include("../config/db.php");

if(isset($_POST['submit']))
{

$name = $_POST['name'];
$email = $_POST['email'];
$course = $_POST['course'];
$semester = $_POST['semester'];

mysqli_query($conn,"INSERT INTO students

(name,email,course,semester)

VALUES

('$name','$email','$course','$semester')");

$success = "Student Added Successfully";

}

?>

<link rel="stylesheet" href="../css/tech.css">

<style>

.form-grid{

display:grid;

grid-template-columns:1fr 1fr;

gap:15px;

}

.full{

grid-column:1 / 3;

}

.success{

margin-bottom:15px;

color:#22c55e;

}

</style>

<div class="container">

<div class="card">

<h2>Add New Student</h2>

<?php

if(isset($success))
echo "<div class='success'>$success</div>";

?>

<form method="POST">

<div class="form-grid">

<div>

<label>Student Name</label>

<input

type="text"
name="name"

placeholder="Enter Full Name"

required

>

</div>

<div>

<label>Email</label>

<input

type="email"
name="email"

placeholder="example@gmail.com"

required

>

</div>

<div>

<label>Course</label>

<input

type="text"
name="course"

placeholder="B.Tech CSE"

required

>

</div>

<div>

<label>Semester</label>

<input

type="number"
name="semester"

placeholder="1 - 8"

required

>

</div>

<div class="full">

<button name="submit">

Add Student

</button>

</div>

</div>

</form>

</div>

</div>