<?php
// db.php - Database connection configuration for library_db

$host     = "127.0.0.1"; // Using 127.0.0.1 avoids local socket issues on Windows
$username = "root";
$password = "";          // Default XAMPP/WAMP password is blank
$database = "library_db";
$port     = 3306;        // Change to 3307 if your local environment uses a custom port

// Create connection using MySQLi
$connection = mysqli_connect($host, $username, $password, $database, $port);

// Check if connection failed
if (!$connection) {
    die("<div style='font-family: Arial, sans-serif; padding: 20px; background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; border-radius: 5px; max-width: 600px; margin: 20px auto;'>" .
        "<h3>Database Connection Failed</h3>" .
        "<p><strong>Error:</strong> " . mysqli_connect_error() . "</p>" .
        "<p>Please ensure MySQL is running in your local server control panel and your database <code>library_db</code> exists.</p>" .
        "</div>");
}

// Set character set to UTF-8
mysqli_set_charset($connection, "utf8mb4");
?>