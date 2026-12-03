<?php
include "db.php";
?>
<!doctype html>
<html>
<head>
<meta charset="UTF-8">
<title>Simple Chat</title>
<script>
function sendChat() {
    var name = document.getElementById("name").value;
    var password = document.getElementById("password").value;
    var message = document.getElementById("message").value;

    var http1 = new XMLHttpRequest();
    http1.onreadystatechange = function() {
        if (this.readyState == 4 && this.status == 200) {
            document.getElementById("warning").innerHTML = this.responseText;
        }
    };
    http1.open("GET", "sendChat.php?name=" + name + "&password=" + password + "&message=" + message, true);
    http1.send();
}

function getChat() {
    var listenName = document.getElementById("listenName").value;

    if (listenName == "") {
        return;
    }

    var http2 = new XMLHttpRequest();
    http2.onreadystatechange = function() {
        if (this.readyState == 4 && this.status == 200) {
            document.getElementById("chatDisplay").value = this.responseText;
        }
    };
    http2.open("GET", "getChat.php?name=" + listenName, true);
    http2.send();
}

function autoListen() {
    getChat();
    setTimeout(autoListen, 2000);
}
</script>
</head>
<body onload="autoListen()">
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
<textarea id="message" rows="5" cols="50" onkeyup="sendChat()"></textarea>
<br>
<span id="warning" style="color: red;"></span>
</form>

<h3>Listen to a Chat</h3>
<form>
<label>Name of the person to listen to:</label>
<input type="text" id="listenName">
<input type="button" value="Listen" onclick="getChat()">
<br>
<textarea id="chatDisplay" rows="5" cols="50" readonly></textarea>
</form>

</body>
</html>