<!-- crud.php -->
<?php

$conn = mysqli_connect("localhost", "root", "", "bca");

if(!$conn)
{
    die("Connection Failed");
}

// INSERT
if(isset($_POST['insert']))
{
    $name = $_POST['name'];
    $course = $_POST['course'];

    $sql = "INSERT INTO students(name, course)
            VALUES('$name', '$course')";

    mysqli_query($conn, $sql);

    echo "Record Inserted Successfully<br><br>";
}

// DELETE
if(isset($_GET['delete']))
{
    $id = $_GET['delete'];

    mysqli_query($conn, "DELETE FROM students WHERE id=$id");
}

// UPDATE
if(isset($_POST['update']))
{
    $id = $_POST['id'];
    $name = $_POST['name'];
    $course = $_POST['course'];

    mysqli_query($conn,
    "UPDATE students SET
    name='$name',
    course='$course'
    WHERE id=$id");
}

?>

<form method="post">

    Name:
    <input type="text" name="name" required><br><br>

    Course:
    <input type="text" name="course" required><br><br>

    <input type="submit" name="insert" value="Insert">

</form>

<hr>

<h3>Student Records</h3>

<table border="1" cellpadding="10">

<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Course</th>
    <th>Action</th>
</tr>

<?php

$result = mysqli_query($conn, "SELECT * FROM students");

while($row = mysqli_fetch_assoc($result))
{
?>

<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['name']; ?></td>
    <td><?php echo $row['course']; ?></td>

    <td>
        <a href="crud.php?delete=<?php echo $row['id']; ?>">
            Delete
        </a>
    </td>
</tr>

<?php
}
?>

</table>