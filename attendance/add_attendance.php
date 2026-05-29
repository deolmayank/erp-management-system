<?php

include("../config/db.php");

if(isset($_POST['submit']))
{

$student_id = $_POST['student_id'];

$date = $_POST['date'];

$status = $_POST['status'];

mysqli_query($conn,"INSERT INTO attendance
(student_id,date,status)

VALUES
('$student_id','$date','$status')");

$success="Attendance Marked Successfully";

}

?>

<link rel="stylesheet" href="../css/tech.css">

<div class="container">

<div class="card">

<h2>Mark Attendance</h2>

<?php

if(isset($success))

echo "<p>$success</p>";

?>

<form method="POST">

<label>Student ID</label>

<input 
type="number"
name="student_id"
placeholder="Enter Student ID"
required
>

<label>Date</label>

<input 
type="date"
name="date"
required
>

<label>Status</label>

<select name="status">

<option value="Present">

Present

</option>

<option value="Absent">

Absent

</option>

</select>

<br><br>

<button name="submit">

Submit Attendance

</button>

</form>

</div>

</div>