<!-- login_get.php -->
<html>
<body>

<form method="get" action="">
    Username:
    <input type="text" name="username"><br><br>

    Password:
    <input type="password" name="password"><br><br>

    <input type="submit" value="Login">
</form>

<?php

if(isset($_GET['username']))
{
    $username = $_GET['username'];
    $password = $_GET['password'];

    echo "<h3>Using GET Method</h3>";
    echo "Username: $username <br>";
    echo "Password: $password";
}

?>

</body>
</html>