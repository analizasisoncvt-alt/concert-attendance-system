<?php 
// 1. Include the database connection file
require_once 'dbConfig.php'; 

// 2. Prepare the SQL statement to select only ONE specific record (ID number 1)
$stmt = $pdo->prepare("SELECT * FROM attendances WHERE id = 1");

// 3. Execute the statement
$stmt->execute();

// 4. Use fetch() to get only one single row from the result set
$result = $stmt->fetch(PDO::FETCH_ASSOC);

// 5. Render the result in the browser
echo "<h3>Fetch Single Record (ID 1):</h3>";
echo "<pre>";
print_r($result); 
echo "</pre>";
?>