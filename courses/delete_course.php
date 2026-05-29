<?php

include("../config/db.php");

$id = $_GET['id'];

$query = "DELETE FROM courses WHERE id='$id'";

mysqli_query($conn,$query);

echo "Course Deleted";

?>