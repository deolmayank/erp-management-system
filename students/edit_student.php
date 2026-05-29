<?php

include("../config/db.php");

$id = $_GET['id'];

$result = mysqli_query($conn,"SELECT * FROM students WHERE id='$id'");

$data = mysqli_fetch_assoc($result);

if(isset($_POST['update']))
{

$name = $_POST['name'];
$email = $_POST['email'];
$course = $_POST['course'];
$semester = $_POST['semester'];

mysqli_query($conn,"UPDATE students SET

name='$name',
email='$email',
course='$course',
semester='$semester'

WHERE id='$id'");

header("Location:view_students.php");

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

</style>

<div class="container">

<div class="card">

<h2>Edit Student</h2>

<form method="POST">

<div class="form-grid">

<div>

<label>Name</label>

<input
type="text"
name="name"
value="<?php echo $data['name']; ?>"
required
>

</div>

<div>

<label>Email</label>

<input
type="email"
name="email"
value="<?php echo $data['email']; ?>"
required
>

</div>

<div>

<label>Course</label>

<input
type="text"
name="course"
value="<?php echo $data['course']; ?>"
required
>

</div>

<div>

<label>Semester</label>

<input
type="number"
name="semester"
value="<?php echo $data['semester']; ?>"
required
>

</div>

<div class="full">

<button name="update">

Update Student

</button>

</div>

</div>

</form>

</div>

</div>