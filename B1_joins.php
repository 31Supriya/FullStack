<!--CREATE DATABASE college;

USE college;

CREATE TABLE departments(
    dept_id INT PRIMARY KEY AUTO_INCREMENT,
    dept_name VARCHAR(50)
);

CREATE TABLE students(
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(50),
    marks INT,
    dept_id INT,
    FOREIGN KEY(dept_id) REFERENCES departments(dept_id)
);-->

<!-- joins_subquery_prepared.php -->

<?php

$conn = mysqli_connect("localhost", "root", "", "college");

if(!$conn)
{
    die("Connection Failed");
}

// Prepared Statement Insert
$name = "Rahul";
$marks = 85;
$dept = 1;

$stmt = $conn->prepare(
"INSERT INTO students(name, marks, dept_id)
VALUES (?, ?, ?)"
);

$stmt->bind_param("sii", $name, $marks, $dept);

$stmt->execute();

echo "Record Inserted Successfully<br><br>";

// JOIN Query
$sql = "SELECT students.name,
departments.dept_name
FROM students
INNER JOIN departments
ON students.dept_id = departments.dept_id";

$result = mysqli_query($conn, $sql);

echo "<h3>Student Details Using JOIN</h3>";

while($row = mysqli_fetch_assoc($result))
{
    echo $row['name'] . " - "
    . $row['dept_name'] . "<br>";
}

// Subquery
echo "<h3>Students Scoring Above Average</h3>";

$subquery = "SELECT name, marks
FROM students
WHERE marks >
(SELECT AVG(marks) FROM students)";

$result2 = mysqli_query($conn, $subquery);

while($row = mysqli_fetch_assoc($result2))
{
    echo $row['name'] . " - "
    . $row['marks'] . "<br>";
}

?>