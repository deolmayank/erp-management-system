<?php

include("../config/db.php");

if(isset($_POST['submit']))
{

$student_id = $_POST['student_id'];

$subject = $_POST['subject'];

$marks = $_POST['marks'];

mysqli_query($conn,"INSERT INTO results

(student_id,subject,marks)

VALUES

('$student_id','$subject','$marks')");

$success="Result Added Successfully";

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

<h2>Add Student Result</h2>

<?php

if(isset($success))
echo "<div class='success'>$success</div>";

?>

<form method="POST">

<div class="form-grid">

<div>

<label>Student ID</label>

<input
type="number"
name="student_id"
placeholder="Enter Student ID"
required
>

</div>

<div>

<label>Subject</label>

<input
type="text"
name="subject"
placeholder="Example: Mathematics"
required
>

</div>

<div>

<label>Marks</label>

<input
type="number"
name="marks"
placeholder="Enter Marks"
required
>

</div>

<div class="full">

<button name="submit">

Add Result

</button>

</div>

</div>

</form>

</div>

</div>