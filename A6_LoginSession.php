<!-- session_cookie.php -->
<?php
session_start();

if(isset($_POST['login']))
{
    $username = $_POST['username'];

    // Session
    $_SESSION['user'] = $username;

    // Cookie
    setcookie("username", $username, time()+3600);

    echo "Login Successful<br><br>";
}

?>

<form method="post">

    Username:
    <input type="text" name="username" required><br><br>

    <input type="submit" name="login" value="Login">

</form>

<?php

if(isset($_SESSION['user']))
{
    echo "Session Username: " . $_SESSION['user'] . "<br>";
}

if(isset($_COOKIE['username']))
{
    echo "Cookie Username: " . $_COOKIE['username'];
}

?>