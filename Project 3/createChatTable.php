<!doctype html>
<html>
<head>
<meta charset="UTF-8">
<title>Create Chat Table</title>
</head>
<body>

<?php
include "db.php";

$query1 = "CREATE TABLE Chat (
    Name VARCHAR(30) NOT NULL PRIMARY KEY,
    Password VARCHAR(20) NOT NULL,
    ChatContent TEXT
)";
$createtable = mysqli_query($con, $query1);

$query2 = "INSERT INTO Chat (Name, Password, ChatContent) VALUES
('alex', '1111', ''),
('brian', '2222', ''),
('carla', '3333', ''),
('dana', '4444', '')
";
$insertdata = mysqli_query($con, $query2);

$query3 = "SELECT * FROM Chat";
$printdata = mysqli_query($con, $query3);

echo "<table border='1'>
<tr><th>Name</th><th>Password</th><th>Chat Content</th></tr>";
while ($row = mysqli_fetch_array($printdata))
{
    echo "<tr>";
    echo "<td>" . $row['Name'] . "</td>";
    echo "<td>" . $row['Password'] . "</td>";
    echo "<td>" . $row['ChatContent'] . "</td>";
    echo "</tr>";
}
echo "</table>";

mysqli_close($con);
?>

</body>
</html>