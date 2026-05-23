<!-- filehandling.php -->
<?php

$file = "student.txt";

// Writing to file
$data = "Welcome to PHP File Handling.";

file_put_contents($file, $data);

echo "Data written successfully.<br><br>";

// Reading from file
$content = file_get_contents($file);

echo "File Content:<br>";
echo $content;

?>