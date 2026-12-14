<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Lab 5a Q3</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <a class="home" href="../index.php">&larr; Back to Lab 5</a>
<div class="box wide">

<?php

function calculateArea($width, $length)
{
    $area = $width * $length;
    return $area;
}

$width = 4;
$length = 2;

$result = calculateArea($width, $length);

echo "<h2>Rectangle Area</h2>";
echo "<p>The area of a rectangle with a width of " . $width
     . " and a length of " . $length . " is " . $result . ".</p>";

?>

</div>
</body>
</html>
