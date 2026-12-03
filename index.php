<?php
// index.php - variables, conditions, and loops

$name = "World";
$hour = (int) date("H");

if ($hour < 12) {
    $greeting = "Good morning";
} elseif ($hour < 18) {
    $greeting = "Good afternoon";
} else {
    $greeting = "Good evening";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Hello PHP</title>
</head>
<body>
    <h1><?= $greeting ?>, <?= $name ?>!</h1>
    <p>Today is <?= date("l, F j, Y") ?>.</p>

    <h2>Count to 5</h2>
    <ul>
        <?php for ($i = 1; $i <= 5; $i++): ?>
            <li>Number <?= $i ?></li>
        <?php endfor; ?>
    </ul>
</body>
</html>
