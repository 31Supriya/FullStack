<!-- login_post.php -->
<html>
<body>

<form method="post" action="">
    Username:
    <input type="text" name="username"><br><br>

    Password:
    <input type="password" name="password"><br><br>

    <input type="submit" name="submit" value="Login">
</form>

<?php

if(isset($_POST['submit']))
{
    $username = $_POST['username'];
    $password = $_POST['password'];

    echo "<h3>Using POST Method</h3>";
    echo "Username: $username <br>";
    echo "Password: $password";
}

?>

</body>
</html>