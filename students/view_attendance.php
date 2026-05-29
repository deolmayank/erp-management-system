<?php

include("../config/db.php");

$result = mysqli_query(
$conn,
"SELECT * FROM attendance WHERE student_id=1"
);

?>

<!DOCTYPE html>

<html>

<head>

<title>Attendance</title>

<style>

body{
font-family:Arial;
background:#0f172a;
color:white;
padding:30px;
}

table{
width:80%;
border-collapse:collapse;
background:#1e293b;
}

th,td{
padding:12px;
border:1px solid #334155;
text-align:center;
}

th{
background:#2563eb;
}

</style>

</head>

<body>

<h2>My Attendance</h2>

<table>

<tr>
<th>Date</th>
<th>Status</th>
</tr>

<?php

while($row=mysqli_fetch_assoc($result))
{

echo "<tr>";

echo "<td>".$row['date']."</td>";

echo "<td>".$row['status']."</td>";

echo "</tr>";

}

?>

</table>

</body>

</html>