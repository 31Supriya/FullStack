CREATE TABLE users(
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50),
    password VARCHAR(255)
);
<!-- login.php -->

<?php

$conn = mysqli_connect("localhost", "root", "", "college");

if(isset($_POST['login']))
{
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users
    WHERE username='$username'";

    $result = mysqli_query($conn, $sql);

    $user = mysqli_fetch_assoc($result);

    if($user &&
    password_verify($password, $user['password']))
    {
        echo "Login Successful";
    }
    else
    {
        echo "Invalid Username or Password";
    }
}

?>

<form method="post">

Username:
<input type="text" name="username"><br><br>

Password:
<input type="password" name="password"><br><br>

<input type="submit" name="login" value="Login">

</form>