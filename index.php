<?php

declare(strict_types=1);

/*
========================================================
Q1. Convert string "42" to int and "3.14" to float
========================================================
*/

$string1 = "42";
$string2 = "3.14";

$int = (int)$string1;
$float = (float)$string2;

$sum = $int + $float;

echo "Q1: Sum = " . $sum . "<br><br>";


/*
========================================================
Q2. Cast "25abc" to int
========================================================
*/

$value = "25abc";

$result = (int)$value;

echo "Q2: " . $result . "<br><br>";


/*
========================================================
Q3. Function convertAndSum()
========================================================
*/

function convertAndSum(array $items): float
{
    $sum = 0;

    foreach ($items as $item)
    {
        if (is_numeric($item))
        {
            $sum += (float)$item;
        }
    }

    return $sum;
}

$items = ["10", "20.5", "5"];

echo "Q3: " . convertAndSum($items) . "<br><br>";


/*
========================================================
Q4. Type juggling
========================================================
*/

$string = "20";
$boolean = true;
$float = 10.5;

$result = $string + $boolean + $float;

echo "Q4: " . $result . "<br><br>";


/*
========================================================
Q5. sanitizeFormInput()
========================================================
*/

function sanitizeFormInput(array $data): array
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

echo "Q5:<br>";
print_r(sanitizeFormInput($form));
echo "<br><br>";


/*
========================================================
Q6. Positive, Negative or Zero
========================================================
*/

$number = -10;

if ($number > 0)
{
    echo "Q6: Positive<br><br>";
}
elseif ($number < 0)
{
    echo "Q6: Negative<br><br>";
}
else
{
    echo "Q6: Zero<br><br>";
}


/*
========================================================
Q7. Student Grade
========================================================
*/

$marks = 85;

if ($marks >= 90)
{
    $grade = "Grade A";
}
elseif ($marks >= 80)
{
    $grade = "Grade B";
}
elseif ($marks >= 70)
{
    $grade = "Grade C";
}
elseif ($marks >= 60)
{
    $grade = "Grade D";
}
else
{
    $grade = "Grade F";
}

echo "Q7: " . $grade . "<br><br>";


/*
========================================================
Q8. Ternary Operator - Even or Odd
========================================================
*/

$number = 15;

$result = ($number % 2 == 0) ? "Even" : "Odd";

echo "Q8: " . $result . "<br><br>";


/*
========================================================
Q9. Number of Days in a Month
========================================================
*/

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
        echo "Q9: 31 Days<br><br>";
        break;

    case 4:
    case 6:
    case 9:
    case 11:
        echo "Q9: 30 Days<br><br>";
        break;

    case 2:
        echo "Q9: 28 or 29 Days<br><br>";
        break;

    default:
        echo "Q9: Invalid Month<br><br>";
}


/*
========================================================
Q10. Classify Triangle
========================================================
*/

function classifyTriangle($a, $b, $c): string
{
    if ($a <= 0 || $b <= 0 || $c <= 0)
    {
        return "Invalid Triangle";
    }

    if (($a + $b <= $c) ||
        ($a + $c <= $b) ||
        ($b + $c <= $a))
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

echo "Q10: " . classifyTriangle(5, 5, 5) . "<br><br>";


/*
========================================================
Q11. Final Grade
========================================================
*/

function getFinalGrade($marks, $attendance): string
{
    if ($attendance < 75)
    {
        return "Detained";
    }

    if ($marks >= 40)
    {
        return "Pass";
    }

    return "Fail";
}

echo "Q11: " . getFinalGrade(70, 85) . "<br><br>";


/*
========================================================
Q12. Even Numbers from 1 to 50
========================================================
*/

echo "Q12: ";

for ($i = 2; $i <= 50; $i += 2)
{
    echo $i . " ";
}

echo "<br><br>";


/*
========================================================
Q13. Factorial using while loop
========================================================
*/

$number = 5;
$factorial = 1;

while ($number > 0)
{
    $factorial *= $number;
    $number--;
}

echo "Q13: Factorial = " . $factorial . "<br><br>";


/*
========================================================
Q14. Do-While until 0 is entered
========================================================
*/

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

echo "Q14: Numbers Entered = " . $count . "<br><br>";


/*
========================================================
Q15. Pattern using Nested Loops
========================================================
*/

echo "Q15:<br>";

for ($i = 1; $i <= 5; $i++)
{
    for ($j = 1; $j <= $i; $j++)
    {
        echo $j . " ";
    }

    echo "<br>";
}

echo "<br>";


/*
========================================================
Q16. Prime Numbers from 1 to 100
========================================================
*/

echo "Q16: ";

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

echo "<br><br>";


/*
========================================================
Q17. Multiplication Table - Skip Multiples of 5
========================================================
*/

function printMultiplicationTable($num, $limit): void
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

echo "Q17:<br>";

printMultiplicationTable(7, 10);

echo "<br>";


/*
========================================================
Q18. Palindrome
========================================================
*/

function isPalindrome(string $string): bool
{
    return $string === strrev($string);
}

echo "Q18: ";

echo isPalindrome("madam") ? "true" : "false";

echo "<br><br>";


/*
========================================================
Q19. Calculate BMI
========================================================
*/

function calculateBMI(float $weight = 70, float $height = 1.75): float
{
    return $weight / ($height * $height);
}

echo "Q19: BMI = " . calculateBMI() . "<br><br>";


/*
========================================================
Q20. Convert Temperature
========================================================
*/

function convertTemperature(
    float $value,
    string $unit = "C"
): float
{
    if ($unit === "C")
    {
        return ($value * 9 / 5) + 32;
    }
    elseif ($unit === "F")
    {
        return ($value - 32) * 5 / 9;
    }

    return $value;
}

echo "Q20: Celsius to Fahrenheit = "
    . convertTemperature(25, "C")
    . "<br><br>";


/*
========================================================
Q21. Find Median using Variadic Function
========================================================
*/

function findMedian(...$numbers): float|int
{
    if (count($numbers) === 0)
    {
        return 0;
    }

    sort($numbers);

    $count = count($numbers);
    $middle = intdiv($count, 2);

    if ($count % 2 == 0)
    {
        return ($numbers[$middle - 1] + $numbers[$middle]) / 2;
    }

    return $numbers[$middle];
}

echo "Q21: Median = "
    . findMedian(10, 5, 8, 20, 15)
    . "<br><br>";


/*
========================================================
Q22. Strict Types + Custom Exception
========================================================
*/

class DivisionByZeroCustomException extends Exception
{
}

function divide(int $a, int $b): float
{
    if ($b === 0)
    {
        throw new DivisionByZeroCustomException(
            "Cannot divide by zero."
        );
    }

    return $a / $b;
}

try
{
    echo "Q22: Result = " . divide(10, 2) . "<br><br>";
}
catch (DivisionByZeroCustomException $e)
{
    echo "Q22: Error = " . $e->getMessage() . "<br><br>";
}


/*
========================================================
Q23. Generate Invoice
========================================================
*/

function generateInvoice(
    string $customer,
    array $items,
    float $taxRate = 0.05
): array
{
    $subtotal = 0;

    foreach ($items as $item)
    {
        $subtotal += $item["price"] * $item["quantity"];
    }

    $tax = $subtotal * $taxRate;
    $grandTotal = $subtotal + $tax;

    return [
        "customer" => $customer,
        "items" => $items,
        "subtotal" => $subtotal,
        "tax" => $tax,
        "grand_total" => $grandTotal
    ];
}

$invoiceItems = [
    [
        "name" => "Laptop",
        "price" => 1000,
        "quantity" => 1
    ],
    [
        "name" => "Mouse",
        "price" => 25,
        "quantity" => 2
    ],
    [
        "name" => "Keyboard",
        "price" => 50,
        "quantity" => 1
    ]
];

$invoice = generateInvoice(
    customer: "Ali",
    items: $invoiceItems,
    taxRate: 0.05
);

echo "Q23:<br>";
print_r($invoice);

echo "<br><br>";


/*
========================================================
Q24. Largest and Smallest Number
========================================================
*/

$numbers = [25, 10, 45, 5, 30, 15];

$largest = $numbers[0];
$smallest = $numbers[0];

foreach ($numbers as $number)
{
    if ($number > $largest)
    {
        $largest = $number;
    }

    if ($number < $smallest)
    {
        $smallest = $number;
    }
}

echo "Q24: Largest Number = " . $largest . "<br>";
echo "Q24: Smallest Number = " . $smallest . "<br><br>";


/*
========================================================
Q25. Students and Grades
========================================================
*/

$students = [
    "Ali" => 85,
    "Ahmed" => 72,
    "Sara" => 91,
    "Ayesha" => 65,
    "Usman" => 55
];

echo "Q25:<br>";

foreach ($students as $name => $marks)
{
    if ($marks >= 80)
    {
        $grade = "A";
    }
    elseif ($marks >= 60)
    {
        $grade = "B";
    }
    else
    {
        $grade = "C";
    }

    echo $name
        . " - Marks: "
        . $marks
        . " - Grade: "
        . $grade
        . "<br>";
}

echo "<br>";


/*
========================================================
Q26. Remove Duplicates without array_unique()
========================================================
*/

function removeDuplicates(array $arr): array
{
    $cleaned = [];

    foreach ($arr as $value)
    {
        if (!in_array($value, $cleaned, true))
        {
            $cleaned[] = $value;
        }
    }

    return $cleaned;
}

$duplicateNumbers = [
    10,
    20,
    10,
    30,
    20,
    40,
    30
];

echo "Q26:<br>";

print_r(removeDuplicates($duplicateNumbers));

echo "<br><br>";


/*
========================================================
Q27. Reverse Array without array_reverse()
========================================================
*/

function reverseWithoutBuiltin(array $arr): array
{
    $reversed = [];

    for ($i = count($arr) - 1; $i >= 0; $i--)
    {
        $reversed[] = $arr[$i];
    }

    return $reversed;
}

$reverseNumbers = [
    10,
    20,
    30,
    40,
    50
];

echo "Q27:<br>";

print_r(reverseWithoutBuiltin($reverseNumbers));

echo "<br><br>";


/*
========================================================
Q28. Total Inventory Value
========================================================
*/

$products = [
    [
        "name" => "Laptop",
        "price" => 1000,
        "stock" => 5
    ],
    [
        "name" => "Mouse",
        "price" => 25,
        "stock" => 10
    ],
    [
        "name" => "Keyboard",
        "price" => 50,
        "stock" => 8
    ]
];

$totalInventoryValue = 0;

foreach ($products as $product)
{
    $totalInventoryValue +=
        $product["price"] * $product["stock"];
}

echo "Q28: Total Inventory Value = $"
    . $totalInventoryValue
    . "<br><br>";


/*
========================================================
Q29. Merge and Sort Inventory
========================================================
*/

function mergeAndSortInventory(
    array $storeA,
    array $storeB
): array
{
    $inventory = $storeA;

    foreach ($storeB as $product => $stock)
    {
        if (isset($inventory[$product]))
        {
            $inventory[$product] += $stock;
        }
        else
        {
            $inventory[$product] = $stock;
        }
    }

    ksort($inventory);

    return $inventory;
}

$storeA = [
    "Laptop" => 10,
    "Mouse" => 20,
    "Keyboard" => 15
];

$storeB = [
    "Mouse" => 10,
    "Monitor" => 5,
    "Laptop" => 3
];

$result = mergeAndSortInventory(
    $storeA,
    $storeB
);

echo "Q29:<br>";

print_r($result);

echo "<br><br>";


/*
========================================================
Q30. Simple Cart Simulator
========================================================
*/

$cart = [];

echo "Q30:<br>";

echo "Initial Cart:<br>";
print_r($cart);
echo "<br><br>";


array_push($cart, "Laptop");

echo "After adding Laptop:<br>";
print_r($cart);
echo "<br><br>";


array_push($cart, "Mouse");

echo "After adding Mouse:<br>";
print_r($cart);
echo "<br><br>";


array_push($cart, "Keyboard");

echo "After adding Keyboard:<br>";
print_r($cart);
echo "<br><br>";


$removedItem = array_pop($cart);

echo "After undoing last item ("
    . $removedItem
    . "):<br>";

print_r($cart);

echo "<br><br>";


$processedItem = array_shift($cart);

echo "Processed oldest item: "
    . $processedItem
    . "<br>";

echo "Final Cart:<br>";

print_r($cart);

echo "<br><br>";


/*
========================================================
Q31. Combine Coordinates
========================================================
*/

function combineCoordinates(array ...$points): array
{
    $totalX = 0;
    $totalY = 0;

    foreach ($points as [$x, $y])
    {
        $totalX += $x;
        $totalY += $y;
    }

    return [$totalX, $totalY];
}

$point1 = [10, 20];
$point2 = [5, 15];
$point3 = [3, 7];

[$totalX, $totalY] = combineCoordinates(
    ...[$point1, $point2, $point3]
);

echo "Q31: Total X = " . $totalX . "<br>";
echo "Q31: Total Y = " . $totalY . "<br>";

?>
```
