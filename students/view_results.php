<?php

include("../config/db.php");

$result = mysqli_query(
$conn,
"SELECT * FROM results WHERE student_id=1"
);

?>

<!DOCTYPE html>

<html>

<head>

<title>Results</title>

<style>

body{
font-family:Poppins;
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

<h2>My Results</h2>

<table>

<tr>
<th>Subject</th>
<th>Marks</th>
</tr>

<?php

while($row=mysqli_fetch_assoc($result))
{
echo "<tr>";
echo "<td>".$row['subject']."</td>";
echo "<td>".$row['marks']."</td>";
echo "</tr>";
}

?>

</table>

</body>

</html>