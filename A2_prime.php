<!-- prime.php -->
<?php

function checkPrime($num)
{
    if ($num <= 1)
    {
        return false;
    }

    for($i = 2; $i < $num; $i++)
    {
        if($num % $i == 0)
        {
            return false;
        }
    }

    return true;
}

if(isset($_POST['submit']))
{
    $number = $_POST['number'];

    if(checkPrime($number))
    {
        echo "$number is a Prime Number";
    }
    else
    {
        echo "$number is NOT a Prime Number";
    }
}

?>

<form method="post">
    Enter Number:
    <input type="number" name="number" required>
    <input type="submit" name="submit" value="Check">
</form>