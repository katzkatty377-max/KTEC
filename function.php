<?php
//PHP Functions – Basic Practice
function greet()  {
    echo "Hello, PHP!";
}
greet();

?>


<?php
//Basic Parameters

function introduce($name) {
    echo "My name is $name";
}
introduce("Alex");

?>


<?php
//Basic Return Function

function nextYearAge($age) {
    return $age + 1;
}
nextYearAge(18);

echo "Next year, your age will be " . nextYearAge(18);

?>


<?php
//Basic Function with Two Parameters

function addNumbers($num1, $num2) {
    return $num1 + $num2;
}
$total = addNumbers(15, 25);

echo "The sum is: $total";

?>


<?php
//Function with Multiplication

function multiplyNumbers($num1, $num2) {
    return $num1 * $num2;
}
$product = multiplyNumbers(12, 5);

echo "The product is: $product";

?>


<?php
//Function with Division

function divideNumbers($num1, $num2) {
    return $num1 / $num2;
}
$quotient = divideNumbers(100, 4);

echo "The quotient is: $quotient";

?>


<?php
//Function with Modulus (%)

function getRemainder($num1, $num2) {
    return $num1 % $num2;
}
$remainder  = getRemainder(17, 5);

echo "The remainder  is: $remainder ";

?>


<?php
//Function with Exponentiation (**)

function calculatePower($base, $exponent) {
    return $base ** $exponent;
}
$result  = calculatePower(2, 5);

echo "The result  is: $result ";

?>


<?php
//Function with Conditional Statement

function checkGrade($score) {
    if ($score >= 75) {
        return "Passed";
    } else {
        return "Failed";
    }
}
$status = checkGrade(85);

echo "Student Status: $status";

?>


<?php
//Function with Looping (for) (ARRAY)

function calculateTotal(array $numbers) {
    $total = 0;
    for ($i = 0; $i < count($numbers); $i++) {
        $total += $numbers[$i];
        
    }
    return $total;
}
$sum = calculateTotal([10, 20, 30, 40, 50]);

echo "The total is: $sum";

?>


<?php
//Function with foreach

function calculateAverage(array $scores) {
    $total = 0;
    foreach ($scores as $score) {
        $total += $score;
    }
    $average = $total / count($scores);
    
    return $average;
}
$average = calculateAverage([85, 90, 80, 95, 100]);

echo "The average score is: $average";
?>