<?php

$student = array(
    array("name" => "Tom", "roll" => 10, "phone" => 9810101010, "semester" => 3, "program" => "BCSIT"),
    array("name" => "Jerry", "roll" => 15, "phone" => 9820202020, "semester" => 5, "program" => "BBA"),
    array("name" => "Henry", "roll" => 18, "phone" => 9823232323, "semester" => 7, "program" => "BHM")
);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student List</title>
    
</head>
<body>
    <table>
        <tr>
            <th>Name</th>
            <th>Roll</th>
            <th>Phone</th>
            <th>Semester</th>
            <th>Program</th>
        </tr>

        <?php foreach ($student as $row) {
            echo "<tr>";

       
            echo "<td>".$row["name"]."</td>";
            echo "<td>".$row["roll"]."</td>";
            echo "<td>".$row["phone"]."</td>";
            echo "<td>".$row["semester"]."</td>";
            echo "<td>".$row["program"]."</td>";
            echo "</tr>";
        } ?>

    </table>
</body>
</html>

<style>
        table {
            border-collapse: collapse;
            width: 60%;
            margin: 20px auto;
        }
        th, td {
            border: 1px solid black;
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: white;
        }
    </style>
