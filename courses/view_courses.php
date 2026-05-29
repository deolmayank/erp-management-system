<?php

include("../config/db.php");

$result = mysqli_query($conn,"SELECT * FROM courses");

?>

<link rel="stylesheet" href="../css/tech.css">

<style>

.action-btn{

padding:6px 12px;

border-radius:6px;

font-size:13px;

margin:2px;

display:inline-block;

}

.edit{

background:linear-gradient(90deg,#0ea5e9,#6366f1);

color:white;

}

.delete{

background:linear-gradient(90deg,#ef4444,#dc2626);

color:white;

}

.action-btn:hover{

transform:scale(1.05);

}

.table-title{

margin-bottom:15px;

font-size:18px;

}

</style>

<div class="container">

<div class="card">

<h2>Course Management</h2>

<p class="table-title">

Manage all courses available in CMD ERP PORTAL

</p>

<table>

<tr>

<th>ID</th>

<th>Course Name</th>

<th>Duration</th>

<th>Edit</th>

<th>Delete</th>

</tr>

<?php

while($row=mysqli_fetch_assoc($result))
{

?>

<tr>

<td>

<?php echo $row['id']; ?>

</td>

<td>

<?php echo $row['course_name']; ?>

</td>

<td>

<?php echo $row['duration']; ?>

</td>

<td>

<a 
class="action-btn edit"
href="edit_course.php?id=<?php echo $row['id']; ?>">

Edit

</a>

</td>

<td>

<a 
class="action-btn delete"
href="delete_course.php?id=<?php echo $row['id']; ?>">

Delete

</a>

</td>

</tr>

<?php

}

?>

</table>

</div>

</div>