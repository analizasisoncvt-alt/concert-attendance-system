<?php
// Database connection settings
$host = "localhost:3307"; 
$user = "root";
$password = "";
$dbname = "rock_concert_db";

// Create a DSN (Data Source Name) string
$dsn = "mysql:host=$host;dbname=$dbname";

try {
    // Create a new PDO instance to connect to the database
    $pdo = new PDO($dsn, $user, $password);

    // Set PDO error mode to exception to catch errors easily
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    // Display an error message if the connection fails
    echo "Connection failed: " . $e->getMessage();
}
?>