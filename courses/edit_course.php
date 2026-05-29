<?php

include("../config/db.php");

$id = $_GET['id'];

$result = mysqli_query($conn,"SELECT * FROM courses WHERE id='$id'");

$data = mysqli_fetch_assoc($result);

if(isset($_POST['update']))
{

$course_name = $_POST['course_name'];

$duration = $_POST['duration'];

mysqli_query($conn,"UPDATE courses SET

course_name='$course_name',
duration='$duration'

WHERE id='$id'");

header("Location:view_courses.php");

}

?>

<link rel="stylesheet" href="../css/tech.css">

<div class="container">

<div class="card">

<h2>Edit Course</h2>

<form method="POST">

<label>Course Name</label>

<input
type="text"
name="course_name"
value="<?php echo $data['course_name']; ?>"
required
>

<label>Duration</label>

<input
type="text"
name="duration"
value="<?php echo $data['duration']; ?>"
required
>

<br><br>

<button name="update">

Update Course

</button>

</form>

</div>

</div>