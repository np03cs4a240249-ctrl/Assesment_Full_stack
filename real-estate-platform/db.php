

<?php
// db.php
// Handles the connection to the MySQL database.

// --- Database Configuration ---
define('DB_HOST', 'localhost');    // Database host (usually 'localhost')
define('DB_USER', 'np03cs4a240249');         // Database username
define('DB_PASS', 'MygQgGtTxO');             // Database password
define('DB_NAME', 'np03cs4a240249'); // Database name

// --- Create Database Connection ---
try {
    // Create a new PDO instance
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);

    // Set the PDO error mode to exception
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    // If connection fails, kill the script and show an error message
    die("ERROR: Could not connect. " . $e->getMessage());
}
?>