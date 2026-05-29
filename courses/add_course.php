<?php

include("../config/db.php");

if(isset($_POST['submit']))
{

$course_name = $_POST['course_name'];

$duration = $_POST['duration'];

mysqli_query($conn,"INSERT INTO courses
(course_name,duration)

VALUES
('$course_name','$duration')");

$success="Course Added Successfully";

}

?>

<link rel="stylesheet" href="../css/tech.css">

<div class="container">

<div class="card">

<h2>Add Course</h2>

<?php

if(isset($success))

echo "<p>$success</p>";

?>

<form method="POST">

<label>Course Name</label>

<input 
type="text"
name="course_name"
placeholder="Enter Course Name"
required
>

<label>Duration</label>

<input 
type="text"
name="duration"
placeholder="Example: 4 Years"
required
>

<br><br>

<button name="submit">

Add Course

</button>

</form>

</div>

</div>