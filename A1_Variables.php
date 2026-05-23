<!-- variables.php -->
<?php

// Variables
$name = "Supriya";
$age = 21;
$marks = 85.5;
$isStudent = true;

// Constant
define("COLLEGE", "PeopleTree Education Society");

// Displaying values
echo "<h2>PHP Variables and Data Types</h2>";

echo "Name: " . $name . "<br>";
echo "Age: " . $age . "<br>";
echo "Marks: " . $marks . "<br>";
echo "Student Status: " . $isStudent . "<br>";
echo "College: " . COLLEGE . "<br><br>";

// Displaying data types
echo "Datatype of name: " . gettype($name) . "<br>";
echo "Datatype of age: " . gettype($age) . "<br>";
echo "Datatype of marks: " . gettype($marks) . "<br>";
echo "Datatype of isStudent: " . gettype($isStudent) . "<br>";

?>