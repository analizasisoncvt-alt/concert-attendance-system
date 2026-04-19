<?php require_once 'dbConfig.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Concert Attendance Table</title>
    <style>
        table {
            width: 80%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        table, th, td {
            border: 1px solid black;
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>

    <h2>Rock Concert Attendance List</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Fan Name</th>
            <th>Band Name</th>
            <th>Ticket Price</th>
            <th>Concert Date</th>
        </tr>

        <?php
        // Fetch all records to display in the table
        $stmt = $pdo->prepare("SELECT * FROM attendances");
        $stmt->execute();
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Loop through each record and create a table row
        foreach ($results as $row) {
            echo "<tr>";
            echo "<td>" . $row['id'] . "</td>";
            echo "<td>" . $row['fan_name'] . "</td>";
            echo "<td>" . $row['band_name'] . "</td>";
            echo "<td>" . $row['ticket_price'] . "</td>";
            echo "<td>" . $row['concert_date'] . "</td>";
            echo "</tr>";
        }
        ?>
    </table>

</body>
</html>