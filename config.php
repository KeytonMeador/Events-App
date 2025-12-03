<?php
// Application configuration file - Database setup and global utilities

// Start PHP sessions for user authentication and state management
session_start();

// Database configuration constants
define('DB_HOST', '127.0.0.1');      // MySQL server location
define('DB_NAME', 'event_planner');  // Database name
define('DB_USER', 'root');           // MySQL username
define('DB_PASS', '');               // MySQL password (empty for local development)

/**
 * getPDO() - Singleton function to get database connection
 * Creates a PDO connection on first call and reuses it for all subsequent calls
 * This improves performance by avoiding multiple database connections
 * 
 * @return PDO Database connection object
 */
function getPDO()
{
    static $pdo = null;
    if ($pdo === null) {
        // Build the DSN (Data Source Name) with character set for proper UTF-8 support
        $dsn = 'mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4';
        
        // Configure PDO error handling and result formatting
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,  // Throw exceptions on database errors
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,  // Return results as associative arrays
        ];
        
        // Create and return the PDO connection
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
    }
    return $pdo;
}

/**
 * e() - HTML escape function for output safety
 * Converts HTML special characters to entities to prevent XSS attacks
 * Use this function whenever outputting user-provided data to the page
 * 
 * @param string $str The string to escape
 * @return string The escaped string safe for HTML output
 */
function e($str)
{
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

