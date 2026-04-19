<?php 
// 1. Include the database connection file
require_once 'dbConfig.php'; 

// 2. Prepare the SQL statement to select all records from the table
$stmt = $pdo->prepare("SELECT * FROM attendances");

// 3. Execute the statement to run the query
$stmt->execute();

// 4. Use fetchAll() to get all records as an associative array
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);

// 5. Use the <pre> tag to make the print_r output readable in the browser
echo "<h3>Fetch All Concert Attendances:</h3>";
echo "<pre>";
print_r($results); 
echo "</pre>";
?>