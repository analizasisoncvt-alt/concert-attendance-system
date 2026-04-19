<?php 
// Include the database connection file
require_once 'dbConfig.php'; 

// ID of the record to be deleted
$id = 4;

// Prepare the SQL DELETE statement
$sql = "DELETE FROM attendances WHERE id = :id";
$stmt = $pdo->prepare($sql);

// Execute the statement
$executeQuery = $stmt->execute([':id' => $id]);

if ($executeQuery) {
    echo "<h3>Record with ID $id deleted successfully!</h3>";
} else {
    echo "<h3>Deletion failed.</h3>";
}
?>