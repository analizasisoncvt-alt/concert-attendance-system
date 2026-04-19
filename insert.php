<?php 
// Include the database connection file
require_once 'dbConfig.php'; 

// Data to be inserted
$fan_name = "Ely Buendia";
$band_name = "Eraserheads";
$ticket_price = 6000.00;
$concert_date = "2024-12-25";

// Prepare the SQL INSERT statement
$sql = "INSERT INTO attendances (fan_name, band_name, ticket_price, concert_date) 
        VALUES (:fan_name, :band_name, :ticket_price, :concert_date)";

$stmt = $pdo->prepare($sql);

// Execute the statement with the data
$executeQuery = $stmt->execute([
    ':fan_name' => $fan_name, 
    ':band_name' => $band_name, 
    ':ticket_price' => $ticket_price, 
    ':concert_date' => $concert_date
]);

if ($executeQuery) {
    echo "<h3>New record inserted successfully!</h3>";
} else {
    echo "<h3>Insertion failed.</h3>";
}
?>