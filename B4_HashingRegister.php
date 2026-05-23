<!-- register.php -->

<?php

$conn = mysqli_connect("localhost", "root", "", "college");

if(isset($_POST['register']))
{
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Password Hashing
    $hashedPassword =
    password_hash($password, PASSWORD_BCRYPT);

    $sql = "INSERT INTO users(username, password)
    VALUES('$username', '$hashedPassword')";

    mysqli_query($conn, $sql);

    echo "Registration Successful";
}

?>

<form method="post">

Username:
<input type="text" name="username" required><br><br>

Password:
<input type="password" name="password" required><br><br>

<input type="submit" name="register" value="Register">

</form>