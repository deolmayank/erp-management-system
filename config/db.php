<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "erp_system",
    3306
);

if(!$conn){
    die("Connection Failed: " . mysqli_connect_error());
}

?>
