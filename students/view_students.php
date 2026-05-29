<?php

include("../config/db.php");

$result = mysqli_query($conn,"SELECT * FROM students");

?>

<link rel="stylesheet" href="../css/tech.css">

<style>

.top-bar{

display:flex;

justify-content:space-between;

align-items:center;

margin-bottom:15px;

}

.add-btn{

padding:8px 14px;

border-radius:8px;

background:linear-gradient(90deg,#2563eb,#4f46e5);

color:white;

text-decoration:none;

font-size:14px;

}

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

.search-box{

padding:8px;

border-radius:8px;

border:none;

background:rgba(255,255,255,0.08);

color:white;

}

</style>

<div class="container">

<div class="card">

<div class="top-bar">

<h2>Student Management</h2>

<a class="add-btn" href="add_student.php">

+ Add Student

</a>

</div>

<input

class="search-box"

placeholder="Search student..."

onkeyup="searchStudent(this.value)"

>

<table id="studentTable">

<tr>

<th>ID</th>

<th>Name</th>

<th>Email</th>

<th>Course</th>

<th>Semester</th>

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

<?php echo $row['name']; ?>

</td>

<td>

<?php echo $row['email']; ?>

</td>

<td>

<?php echo $row['course']; ?>

</td>

<td>

<?php echo $row['semester']; ?>

</td>

<td>

<a

class="action-btn edit"

href="edit_student.php?id=<?php echo $row['id']; ?>">

Edit

</a>

</td>

<td>

<a

class="action-btn delete"

href="delete_student.php?id=<?php echo $row['id']; ?>">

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

<script>

function searchStudent(value){

let filter=value.toLowerCase();

let rows=document.querySelectorAll("#studentTable tr");

rows.forEach((row,index)=>{

if(index===0)return;

let text=row.innerText.toLowerCase();

row.style.display=text.includes(filter)?"":"none";

});

}

</script>