<?php
include "db.php";

$name = mysqli_real_escape_string($con, $_GET['name']);

$result = mysqli_query($con, "SELECT ChatContent FROM Chat WHERE Name = '$name'");
$row = mysqli_fetch_array($result);

if ($row)
{
echo $row['ChatContent'];
}
else
{
echo "No chat found for that name";
}

mysqli_close($con);
?>