<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Lab 5a Q2</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <a class="home" href="../index.php">&larr; Back to Lab 5</a>
<div class="box wide">

<?php
$students = [
    [
        'name' => 'Nurin',
        'program' => 'BIS',
        'age' => 21
    ],
    [
        'name' => 'Bob',
        'program' => 'BIP',
        'age' => 20
    ],
    [
        'name' => 'Alice',
        'program' => 'BIT',
        'age' => 22
    ]
];
?>

<h2>Student List</h2>

<table>
    <tr>
        <th>Name</th>
        <th>Program</th>
        <th>Age</th>
    </tr>

    <?php
    foreach ($students as $student) {
        echo "<tr>";
        echo "<td>" . $student['name'] . "</td>";
        echo "<td>" . $student['program'] . "</td>";
        echo "<td>" . $student['age'] . "</td>";
        echo "</tr>";
    }
    ?>

</table>

</div>
</body>
</html>
