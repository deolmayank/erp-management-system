<?php

include("../config/db.php");

$result = mysqli_query($conn,"SELECT * FROM faculty");

?>

<link rel="stylesheet" href="../css/tech.css">

<div class="container">

<div class="card">

<h2>Faculty List</h2>

<table>

<tr>

<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Subject</th>
<th>Edit</th>
<th>Delete</th>

</tr>

<?php

while($row = mysqli_fetch_assoc($result))
{

?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['name']; ?></td>

<td><?php echo $row['email']; ?></td>

<td><?php echo $row['subject']; ?></td>

<td>

<a href="edit_faculty.php?id=<?php echo $row['id']; ?>">

Edit

</a>

</td>

<td>

<a href="delete_faculty.php?id=<?php echo $row['id']; ?>">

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