<?php

include("../config/db.php");

$result = mysqli_query($conn,"SELECT * FROM courses");

?>

<!DOCTYPE html>

<html>

<head>

<title>My Courses</title>

<style>

body{
font-family:Poppins;
background:#0f172a;
color:white;
padding:30px;
}

h2{
margin-bottom:20px;
}

table{
width:100%;
border-collapse:collapse;
background:#1e293b;
border-radius:10px;
overflow:hidden;
}

th{
background:#2563eb;
padding:12px;
}

td{
padding:12px;
text-align:center;
border-bottom:1px solid #334155;
}

tr:hover{
background:#334155;
}

</style>

</head>

<body>

<h2>My Courses</h2>

<table>

<tr>

<th>ID</th>

<th>Course Name</th>

<th>Duration</th>

</tr>

<?php

while($row=mysqli_fetch_assoc($result))
{

echo "<tr>";

echo "<td>".$row['id']."</td>";

echo "<td>".$row['course_name']."</td>";

echo "<td>".$row['duration']."</td>";

echo "</tr>";

}

?>

</table>

</body>

</html>