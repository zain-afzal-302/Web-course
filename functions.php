<?php
// functions.php - functions, arrays, and foreach

function add(int $a, int $b): int {
    return $a + $b;
}

function isEven(int $n): bool {
    return $n % 2 === 0;
}

$fruits = ["Apple", "Banana", "Cherry"];
$person = [
    "name" => "Alice",
    "age"  => 30,
    "city" => "Paris",
];

echo "<h2>Math</h2>";
echo "2 + 3 = " . add(2, 3) . "<br>";
echo "Is 7 even? " . (isEven(7) ? "Yes" : "No") . "<br>";

echo "<h2>Fruits</h2>";
foreach ($fruits as $index => $fruit) {
    echo ($index + 1) . ". $fruit<br>";
}

echo "<h2>Person</h2>";
foreach ($person as $key => $value) {
    echo ucfirst($key) . ": $value<br>";
}
