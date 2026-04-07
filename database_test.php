<?php
// Open file for writing
$logFile = fopen('database_test_log.txt', 'w');

function log_message($message) {
    global $logFile;
    fwrite($logFile, $message . "\n");
}

log_message("PHP Version: " . phpversion());
log_message("PDO MySQL Extension: " . (extension_loaded('pdo_mysql') ? 'Loaded' : 'Not Loaded'));

try {
    log_message("Attempting to connect to MySQL...");
    $dsn = 'mysql:host=127.0.0.1;port=3306';
    $user = 'root';
    $password = '';
    $conn = new PDO($dsn, $user, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    log_message("Connected successfully to MySQL server");
} catch(PDOException $e) {
    log_message("Connection failed: " . $e->getMessage());
    fclose($logFile);
    exit();
}

// If we get here, connection was successful
try {
    $conn->exec("CREATE DATABASE IF NOT EXISTS PROJECT");
    log_message("Created or confirmed PROJECT database exists");
} catch(PDOException $e) {
    log_message("Database creation failed: " . $e->getMessage());
}

fclose($logFile);
?> 