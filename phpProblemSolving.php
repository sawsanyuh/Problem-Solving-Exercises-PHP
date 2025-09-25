<?php
//---------------------------------------------------------------------------------------------------
//A. BASICS (Syntax, Variables, Operators)
/*
// #1. Print "Hello, World!" using PHP.
echo "Hello world!" ."<br>";
print ("Hello world!") ."<br>";
// #2. Declare variables for name, age, and city, then print them.
$name="sawsan";
$age=23;
$city="irbid";
echo $name . $age . $city ."<br>";

// #3. Swap two numbers without using a third variable.
$n1=5;
$n2=10;
$n2=$n2+$n1;
$n1=$n2 - $n1;
$n2=$n2 - $n1;
echo "n1=".$n1 ."<br>"; 
echo "n2=".$n2 ."<br>"; 

// #4. Find the sum of two numbers.
echo $n1+ $n2 ."<br>";
// #5. Find the product of two numbers.
echo $n1* $n2 ."<br>";
// #6. Find the remainder when dividing two numbers.
echo $n1 % $n2 ."<br>";
//#7 . Calculate the average of three numbers.
$number1=2;
$number2=21;
$number3=3;
$average=($number1+$number2+$number3)/3;
echo "average=".$average;
// #8. Convert Celsius to Fahrenheit.
$celsius = 50;
$fahrenheit = ($celsius * 9/5) + 32;
echo $celsius . "°C = " . $fahrenheit . "°F";

//9. Convert hours into minutes and seconds.
$hours = 1;
$minutes = $hours * 60;       
$seconds = $hours * 3600;
echo "minutes:".$minutes; 
echo "seconds:".$seconds;
//#10. Find the square and cube of a number.
$num = 6; 
$square = $num ** 2; 
$cube   = $num ** 3; 

echo "Number: $num\n";
echo "Square: $square\n";
echo "Cube: $cube\n";
*/
//----------------------------------------------------------------------------------------------------
//Conditions (if, else, switch)
//11. Check if a number is even or odd.
/*
function checkEvenOrOdd($number) {
    if ($number % 2 == 0) {
        echo "Number is even\n";
    } else {
        echo "Number is odd\n";
    }
}
$number = 3;
checkEvenOrOdd($number);
*/

//12. Check if a number is positive, negative, or zero.
/*
$n=98;
function checkNumber($n){
    if($n == 0){
        echo "this number is zero";
    }
    elseif($n <0){
        echo "this number is negative";
    }
   else{
    echo "this number is positive";
}}
 checkNumber($n)
*/
//13. Find the largest of three numbers.
/*
$num1 = 14;
$num2 = 7;
$num3 = 21;
if ($num1 >= $num2 && $num1 >= $num3) {
    echo "The largest number is: $num1";
} elseif ($num2 >= $num1 && $num2 >= $num3) {
    echo "The largest number is: $num2";
} else {
    echo "The largest number is: $num3";
}
// or we could use the max() function 
echo "The largest number is: " . max($num1, $num2, $num3);*/

//14. Check if a year is a leap year.
/*
$year = 2024; 
if (($year % 400 == 0) || ($year % 4 == 0 && $year % 100 != 0)) {
    echo "$year is a leap year";
} else {
    echo "$year is not a leap year";}*/

//15. Check if a person is eligible to vote (age ≥ 18).
/*
$age=13;
function checkAge($age){
    if ($age >= 18){
        echo "you have the right to vote";
    }
    else{
        echo "you are not able to vote this year";
    }
}
checkAge($age)*/

//16. Print grade based on marks (A, B, C, F).
/*
$mark = 82; 

if ($mark >= 90) {
    echo "Grade: A";
} elseif ($mark >= 75) {
    echo "Grade: B";
} elseif ($mark >= 50) {
    echo "Grade: C";
} else {
    echo "Grade: F";
}*/
//17. Check if a character is a vowel or consonant.
/*
$char = "a";
$char = strtolower($char);

if (strlen($char) == 1) {
    if (in_array($char, ['a', 'e', 'i', 'o', 'u'])) {
        echo "$char is a vowel";
    } else {
        echo "$char is a consonant";
    }
} else {
    echo "Please enter a character.";
}*/
//18. $Use a switch statement to print the day of the week.
/*
$day="wednesday";
switch($day){
    case "sunday";
    echo "day is sunday";
    break;
    case "monday";
    echo "day is monday";
    break;
    case "tuesday";
    echo "day is tuesday";
    break;
    case "wednesday";
    echo "day is wednesday";
    break;
    case "thursday";
    echo "day is thursday";
    break;
    case "friday";
    echo "day is friday";
    break;

}*/
//19. Check if a number is divisible by 5 and 11.
/*
$num = 55; 

if ($num % 5 == 0 && $num % 11 == 0) {
    echo "$num is divisible by both 5 and 11";
} else {
    echo "$num is not divisible by both 5 and 11";
}*/
//20. Find the absolute value of a number.
/*
$num=-4;
$absolute = abs($num);

echo "The absolute value of $num is: $absolute";*/
//--------------------------------------------------------------------------------------------------------------
//C. Loops (for, while, do-while)
//21. Print numbers from 1 to 10.
/*
for($i=1 ;$i<=10;$i++){
    echo "i=$i";
}*/
//22. Print even numbers between 1 and 50.
/*
for($i=1 ;$i<=50;$i++){
    if ($i%2==0){
     echo "i=$i"."<br>";
    }
   }*/
//23. Print odd numbers between 1 and 50.
/*
for($i=1 ;$i<=50;$i++){
    if ($i%2 !==0){
     echo "i=$i"."<br>";
    }
   }*/
//24. Print the multiplication table of a given number.
/*
$num = 2; 

echo "Multiplication Table of $num:\n";

for ($i = 1; $i <= 10; $i++) {
    $result = $num * $i;
    echo "$num x $i = $result\n"."<br>";
}*/

//25. Find the sum of first 100 natural numbers.
/*
$sum = 0;

for ($i = 1; $i <= 100; $i++) {
    $sum += $i;
}

echo "The sum of the first 100 natural numbers is: $sum";*/
//26. Find the factorial of a number.
 /*
$num=3;
$factorial=1;
for ($i=$num;$i>=1 ;$i--){
     $factorial*= $i;
}
echo $factorial;*/
//27. Print the Fibonacci series up to n terms.
/*
$n = 11; 

$first = 0;
$second = 1;

echo "Fibonacci series up to $n terms: \n";

for ($i = 1; $i <= $n; $i++) {
    echo $first . " ";
    $next = $first + $second;
    $first = $second;
    $second = $next;
}*/
//28. Reverse a given number.
/*
$num = 12345; 
$reverse = 0;
$temp = $num;

while ($temp > 0) {
    $digit = $temp % 10; 
    $reverse = ($reverse * 10) + $digit; 
    $temp = (int)($temp / 10); 
}

echo "The reverse of $num is: $reverse";*/
//29. Count the number of digits in a number.
/*
$num = 12345; /
$count = 0;
$temp = $num;

if ($num == 0) {
    $count = 1; 
} else {
    while ($temp != 0) {
        $temp = (int)($temp / 10); 
        $count++;
    }
}
echo "The number of digits in $num is: $count";*/
//30. Find the sum of digits of a number.
/*
$num = abs(123); 
$sum = 0;
while ($num > 0) {
    $digit = $num % 10; 
    $sum += $digit;       
    $num = (int)($num / 10);
}

echo "The sum of digits is: $sum";*/
//--------------------------------------------------------------------------------------------------------
//D. Arrays
//31. Create an array of numbers and print them.
/*
$numbers=[1,2,3,4,5];
foreach($numbers as $num){
    echo $num." ";
}*/
//32. Find the maximum number in an array.
 /*
$numbers=[1,2,3,4,5];
$max=$numbers[0];
foreach($numbers as $num){
    if ($num>$max){
        $max=$num;
    }
}echo "the max is :".$max;*/

//33. Find the minimum number in an array.
/*
$numbers=[1,2,3,4,5];
$min=$numbers[0];
foreach($numbers as $num){
    if ($num<$min){
        $min=$num;
    }
}echo "the min is :".$min;*/

//34. Find the sum of elements in an array.
/*$numbers=[1,2,3,4,5];
$sum=0;
foreach($numbers as $num){
    $sum+=$num;
}echo "the sum is :".$sum;*/
//35. Find the average of array elements.
/*
$numbers=[1,2,3,4,5];
$sum=0;
$average=0;
foreach($numbers as $num){
    $sum+=$num;
    $average=$sum /count($numbers); 
}echo "the average is :".$average;*/
//36. Count the number of even and odd elements in an array.
/*
$numbers = [1, 2, 3, 4, 5];
$even = 0;
$odd = 0;

foreach ($numbers as $num) {
    if ($num % 2 == 0) {
        $even++;
    } else {
        $odd++;
    }
}

echo "even elements: $even\n";
echo "odd elements: $odd\n";*/
//37. Sort an array in ascending order.
/*
$numbers = [5, 2, 9, 1, 7];
sort($numbers);
print_r($numbers);*/
//37. Sort an array in decending order.
/*
$numbers = [5, 2, 9, 1, 7];
rsort($numbers);
print_r($numbers);*/
//39. Search for an element in an array.
/*
$numbers = [5, 2, 9, 1, 7];
$search = 9;

if (in_array($search, $numbers)) {
    echo "$search is found";
} else {
    echo "$search not found ";
}*/
//40. Remove duplicate elements from an array.
/*
$numbers = [1, 2, 3, 2, 4, 1, 5];
$uniqueNumbers = [];

foreach ($numbers as $num) {
    if (!in_array($num, $uniqueNumbers)) {
        $uniqueNumbers[] = $num;
    }
}
echo "  removed duplicates: ";
print_r($uniqueNumbers);
*/
//-------------------------------------------------------------------------------------------------------------------
//E. Strings
// 41. Find the length of a string
/* $str = "sawsan";
echo strlen($str);*/

// 42. Count the number of vowels in a string
/*$str = "sawsan hani";
echo preg_match_all('/[aeiouAEIOU]/', $str);*/

// 43. Reverse a string without using built-in functions
/*$str = "Hello";
$rev = "";
for ($i = strlen($str)-1; $i >= 0; $i--) $rev .= $str[$i];
echo $rev;*/

// 44. Check if a string is a palindrome
/*$str = "madam";
echo ($str === strrev($str)) ? "Palindrome" : "Not Palindrome";*/

// 45. Convert a string to uppercase and lowercase
/*$str = "Hello";
echo strtoupper($str);
echo strtolower($str);*/

// 46. Replace all spaces in a string with underscores
/*$str = "Hello there";
echo str_replace(" ", "_", $str);*/

// 47. Count the number of words in a string
/*$str = "Hello World";
echo str_word_count($str);*/

// 48. Find the first occurrence of a word in a string
/*$str = "Hello World";
echo strpos($str, "World");*/

// 49. Concatenate two strings
/*$str1 = "Hello ";
$str2 = "World";
echo $str1 . $str2;*/

// 50. Check if a string contains a specific substring
/*$str = "Hello World";
echo (strpos($str, "World") !== false) ? "Found" : "Not Found";*/
?>



