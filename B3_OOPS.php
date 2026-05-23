<!-- oop.php -->

<?php

class Student
{
    // Encapsulation
    private $name;

    public function setName($name)
    {
        $this->name = $name;
    }

    public function getName()
    {
        return $this->name;
    }
}

// Inheritance
class BCAStudent extends Student
{
    public function display()
    {
        echo "Student Name: "
        . $this->getName();
    }
}

// Object Creation
$obj = new BCAStudent();

$obj->setName("Supriya");

$obj->display();

?>