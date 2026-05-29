<?php

include("../config/db.php");

if(isset($_POST['submit']))
{

$name = $_POST['name'];

$email = $_POST['email'];

$subject = $_POST['subject'];

mysqli_query($conn,"INSERT INTO faculty

(name,email,subject)

VALUES

('$name','$email','$subject')");

$success="Faculty Added Successfully";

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

<h2>Add Faculty</h2>

<?php

if(isset($success))

echo "<div class='success'>$success</div>";

?>

<form method="POST">

<div class="form-grid">

<div>

<label>Faculty Name</label>

<input

type="text"
name="name"

placeholder="Enter Faculty Name"

required

>

</div>

<div>

<label>Email</label>

<input

type="email"
name="email"

placeholder="faculty@gmail.com"

required

>

</div>

<div>

<label>Subject</label>

<input

type="text"
name="subject"

placeholder="Example: DBMS"

required

>

</div>

<div class="full">

<button name="submit">

Add Faculty

</button>

</div>

</div>

</form>

</div>

</div>