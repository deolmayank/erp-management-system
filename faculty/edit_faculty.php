<?php

include("../config/db.php");

$id = $_GET['id'];

$result = mysqli_query($conn,"SELECT * FROM faculty WHERE id='$id'");

$data = mysqli_fetch_assoc($result);

if(isset($_POST['update']))
{

$name = $_POST['name'];

$email = $_POST['email'];

$subject = $_POST['subject'];

mysqli_query($conn,"UPDATE faculty SET

name='$name',
email='$email',
subject='$subject'

WHERE id='$id'");

header("Location:view_faculty.php");

}

?>

<link rel="stylesheet" href="../css/tech.css">

<div class="container">

<div class="card">

<h2>Edit Faculty</h2>

<form method="POST">

<label>Name</label>

<input 
type="text"
name="name"
value="<?php echo $data['name']; ?>"
required
>

<label>Email</label>

<input 
type="email"
name="email"
value="<?php echo $data['email']; ?>"
required
>

<label>Subject</label>

<input 
type="text"
name="subject"
value="<?php echo $data['subject']; ?>"
required
>

<br><br>

<button name="update">

Update Faculty

</button>

</form>

</div>

</div>