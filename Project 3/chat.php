<?php
include "db.php";
?>
<!doctype html>
<html>
<head>
<meta charset="UTF-8">
<title>Simple Chat</title>
</head>
<body>
<h2>Simple Chat</h2>

<h3>Current Names in the Chat Table</h3>
<?php
$query1 = "SELECT Name FROM Chat";
$result = mysqli_query($con, $query1);

echo "<table border='1'><tr><th>Name</th></tr>";
while ($row = mysqli_fetch_array($result))
{
echo "<tr><td>" . $row['Name'] . "</td></tr>";
}
echo "</table>";

mysqli_close($con);
?>

<h3>Send a Chat</h3>
<form>
<label>Your Name:</label>
<input type="text" id="name">
<br>
<label>Your Password:</label>
<input type="password" id="password">
<br>
<label>Your Chat Message:</label>
<br>
<textarea id="message" rows="5" cols="50"></textarea>
<br>
<span id="warning"></span>
</form>

<h3>Listen to a Chat</h3>
<form>
<label>Name of the person to listen to:</label>
<input type="text" id="listenName">
<input type="button" value="Listen">
<br>
<textarea id="chatDisplay" rows="5" cols="50" readonly></textarea>
</form>

</body>
</html>