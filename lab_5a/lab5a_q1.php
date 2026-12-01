<!DOCTYPE html>
<html lang="en">
<head>
    <title>Lab 5a Q1</title>
</head>
<body>

<?php
    $name = "Nurin Umairah Binti Syukur";
    $matric = "AI240039";
    $course = "Bachelor of Computer Science (Information Security) with Honours";
    $year = "3.5";
    $address = "Kolej Kediaman Taman Universiti,\nUniversiti Tun Hussein Onn Malaysia (UTHM),\n86400 Parit Raja, Johor, Malaysia";
?>

<h2>My Personal Details</h2>

<table border="1">
    <tr>
        <td>Name</td>
        <td><?php echo $name; ?></td>
    </tr>

    <tr>
        <td>Matric Number</td>
        <td><?php echo $matric; ?></td>
    </tr>

    <tr>
        <td>Course</td>
        <td><?php echo $course; ?></td>
    </tr>

    <tr>
        <td>Year of Study</td>
        <td><?php echo $year; ?></td>
    </tr>

    <tr>
        <td>Address</td>
        <td><?php echo str_replace("\n", "<br>", $address); ?></td>
    </tr>
</table>

</body>
</html>
