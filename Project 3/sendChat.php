<?php
include "db.php";

$name = mysqli_real_escape_string($con, $_GET['name']);
$password = mysqli_real_escape_string($con, $_GET['password']);
$message = mysqli_real_escape_string($con, $_GET['message']);

$query = "UPDATE Chat SET ChatContent = '$message' WHERE Name = '$name' AND Password = '$password'";
mysqli_query($con, $query);

if (mysqli_affected_rows($con) == 0)
{
$check = mysqli_query($con, "SELECT * FROM Chat WHERE Name = '$name' AND Password = '$password'");
if (mysqli_num_rows($check) == 0)
{
echo "WARNING - Chat not updated - wrong name or password";
}
}

mysqli_close($con);
?>