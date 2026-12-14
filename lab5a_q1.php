<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Lab 5a Q1</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <a class="home" href="../index.php">&larr; Back to Lab 5</a>
<div class="box wide">

<?php
    $name = "Nurin Umairah Binti Syukur";
    $matric = "AI240039";
    $course = "Bachelor of Computer Science (Information Security) with Honours";
    $year = "Year 3 (Semester 1)";
    $address = "Kolej Kediaman Taman Universiti,\nUniversiti Tun Hussein Onn Malaysia (UTHM),\n86400 Parit Raja, Johor, Malaysia";
?>

<h2>My Personal Details</h2>

<table class="details">
    <tr>
        <th>Name</th>
        <td><?php echo $name; ?></td>
    </tr>

    <tr>
        <th>Matric Number</th>
        <td><?php echo $matric; ?></td>
    </tr>

    <tr>
        <th>Course</th>
        <td><?php echo $course; ?></td>
    </tr>

    <tr>
        <th>Year of Study</th>
        <td><?php echo $year; ?></td>
    </tr>

    <tr>
        <th>Address</th>
        <td><?php echo str_replace("\n", "<br>", $address); ?></td>
    </tr>
</table>

</div>
</body>
</html>
