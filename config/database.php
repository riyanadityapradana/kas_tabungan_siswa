<?php
// config/database.php
// PDO database connection for kas_tabungan app

// Update these constants to match your XAMPP MySQL settings if needed
define('DB_HOST', 'localhost');
define('DB_NAME', 'kas_tabungan');
define('DB_USER', 'root');
define('DB_PASS', '');

/**
 * Get PDO connection
 * @return PDO
 */
function getPDO()
{
    static $pdo = null;
    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
        } catch (PDOException $e) {
            // In production, don't leak details
            die('Database connection failed: ' . $e->getMessage());
        }
    }
    return $pdo;
}
