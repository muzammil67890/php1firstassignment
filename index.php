Q1. Write a script that takes a string "42" and a string "3.14", converts them to int and float respectively, and prints their sum.
<?php
$string1 = "42";
$string2 = "3.14";

$int = (int)$string1;
$float = (float)$string2;

$sum = $int + $float;

echo "Sum = " . $sum;
?>
Q2. Given $value = "25abc", cast it to (int) and print the result.
<?php
$value = "25abc";

$result = (int)$value;

echo $result;
?>
Q3. Create a function convertAndSum(array $items) that receives an array of mixed string numbers and returns the total sum.
<?php
function convertAndSum(array $items)
{
    $sum = 0;

    foreach ($items as $item)
    {
        if (strpos($item, ".") !== false)
        {
            $sum += (float)$item;
        }
        else
        {
            $sum += (int)$item;
        }
    }

    return $sum;
}

$items = ["10", "20.5", "5"];

echo convertAndSum($items);
?>
Q4. Read three variables of different types (string, boolean, float) and use type juggling to add them together.
<?php
$string = "20";
$boolean = true;
$float = 10.5;

$result = $string + $boolean + $float;

echo $result;
?>
Q5. Build a function sanitizeFormInput(array $data) that casts age to int, price to float and subscribed to bool.
<?php
function sanitizeFormInput(array $data)
{
    return [
        "age" => (int)$data["age"],
        "price" => (float)$data["price"],
        "subscribed" => (bool)$data["subscribed"]
    ];
}

$form = [
    "age" => "22",
    "price" => "199.99",
    "subscribed" => "1"
];

print_r(sanitizeFormInput($form));
?>
Q6. Check whether a number is positive, negative or zero using if-elseif.
<?php
$number = -10;

if ($number > 0)
{
    echo "Positive";
}
elseif ($number < 0)
{
    echo "Negative";
}
else
{
    echo "Zero";
}
?>
Q7. Take student's marks as input and print the grade using if-elseif.
<?php
$marks = 85;

if ($marks >= 90)
{
    echo "Grade A";
}
elseif ($marks >= 80)
{
    echo "Grade B";
}
elseif ($marks >= 70)
{
    echo "Grade C";
}
elseif ($marks >= 60)
{
    echo "Grade D";
}
else
{
    echo "Grade F";
}
?>
Q8. Using the ternary operator, assign "Even" or "Odd".
<?php
$number = 15;

$result = ($number % 2 == 0) ? "Even" : "Odd";

echo $result;
?>
Q9. Use switch to print the number of days in a month.
<?php
$month = 2;

switch ($month)
{
    case 1:
    case 3:
    case 5:
    case 7:
    case 8:
    case 10:
    case 12:
        echo "31 Days";
        break;

    case 4:
    case 6:
    case 9:
    case 11:
        echo "30 Days";
        break;

    case 2:
        echo "28 or 29 Days";
        break;

    default:
        echo "Invalid Month";
}
?>
Q10. Create a function classifyTriangle($a, $b, $c).
<?php
function classifyTriangle($a, $b, $c)
{
    if (($a + $b <= $c) || ($a + $c <= $b) || ($b + $c <= $a))
    {
        return "Invalid Triangle";
    }

    if ($a == $b && $b == $c)
    {
        return "Equilateral";
    }
    elseif ($a == $b || $a == $c || $b == $c)
    {
        return "Isosceles";
    }
    else
    {
        return "Scalene";
    }
}

echo classifyTriangle(5, 5, 5);
?>
Q11. Build a grading function getFinalGrade($marks, $attendance).
<?php
function getFinalGrade($marks, $attendance)
{
    if ($attendance < 75)
    {
        return "Detained";
    }
    else
    {
        if ($marks >= 40)
        {
            return "Pass";
        }
        else
        {
            return "Fail";
        }
    }
}

echo getFinalGrade(70, 85);
?>
Q12. Write a for loop to print all even numbers between 1 and 50.
<?php
for ($i = 2; $i <= 50; $i += 2)
{
    echo $i . " ";
}
?>
Q13. Use a while loop to calculate the factorial of a number.
<?php
$number = 5;
$factorial = 1;

while ($number > 0)
{
    $factorial *= $number;
    $number--;
}

echo $factorial;
?>
Q14. Use a do-while loop until 0 is entered.
<?php
$inputs = [5, 10, 8, 2, 0];

$index = 0;
$count = 0;

do
{
    $num = $inputs[$index];
    $index++;

    if ($num != 0)
    {
        $count++;
    }

} while ($num != 0);

echo "Numbers Entered: " . $count;
?>
Q15. Print the given pattern using nested for loops.
<?php
for ($i = 1; $i <= 5; $i++)
{
    for ($j = 1; $j <= $i; $j++)
    {
        echo $j . " ";
    }

    echo "<br>";
}
?>
Q16. Find all prime numbers between 1 and 100 using for loop, break and continue.
<?php
for ($num = 2; $num <= 100; $num++)
{
    $prime = true;

    for ($i = 2; $i <= sqrt($num); $i++)
    {
        if ($num % $i == 0)
        {
            $prime = false;
            break;
        }
    }

    if (!$prime)
    {
        continue;
    }

    echo $num . " ";
}
?>
Q17. Create a function printMultiplicationTable($num, $limit) and skip multiples of 5 using continue.
<?php
function printMultiplicationTable($num, $limit)
{
    for ($i = 1; $i <= $limit; $i++)
    {
        if (($num * $i) % 5 == 0)
        {
            continue;
        }

        echo $num . " x " . $i . " = " . ($num * $i) . "<br>";
    }
}

printMultiplicationTable(7, 10);
?>
