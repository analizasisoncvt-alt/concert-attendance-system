<?php 
// Include the database connection file
require_once 'dbConfig.php'; 

// New data for the update
$id = 2;
$new_price = 4500.00;

// Prepare the SQL UPDATE statement
$sql = "UPDATE attendances SET ticket_price = :price WHERE id = :id";
$stmt = $pdo->prepare($sql);

// Execute the statement
$executeQuery = $stmt->execute([
    ':price' => $new_price,
    ':id' => $id
]);

if ($executeQuery) {
    echo "<h3>Record ID $id updated successfully!</h3>";
} else {
    echo "<h3>Update failed.</h3>";
}
?>