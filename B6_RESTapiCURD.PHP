CREATE TABLE employees(
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50),
    salary INT
);
<!-- api.php -->

<?php

header("Content-Type: application/json");

$conn = mysqli_connect("localhost", "root", "", "college");

$method = $_SERVER['REQUEST_METHOD'];

// FETCH
if($method == "GET")
{
    $result = mysqli_query($conn,
    "SELECT * FROM employees");

    $data = mysqli_fetch_all($result,
    MYSQLI_ASSOC);

    echo json_encode($data);
}

// ADD
if($method == "POST")
{
    $input = json_decode(
    file_get_contents("php://input"),
    true);

    $name = $input['name'];
    $salary = $input['salary'];

    mysqli_query($conn,
    "INSERT INTO employees(name, salary)
    VALUES('$name', '$salary')");

    echo json_encode([
        "message" => "Record Added"
    ]);
}

// UPDATE
if($method == "PUT")
{
    parse_str($_SERVER['QUERY_STRING'], $query);

    $id = $query['id'];

    $input = json_decode(
    file_get_contents("php://input"),
    true);

    $name = $input['name'];
    $salary = $input['salary'];

    mysqli_query($conn,
    "UPDATE employees
    SET name='$name',
    salary='$salary'
    WHERE id=$id");

    echo json_encode([
        "message" => "Record Updated"
    ]);
}

// DELETE
if($method == "DELETE")
{
    parse_str($_SERVER['QUERY_STRING'], $query);

    $id = $query['id'];

    mysqli_query($conn,
    "DELETE FROM employees
    WHERE id=$id");

    echo json_encode([
        "message" => "Record Deleted"
    ]);
}

?>