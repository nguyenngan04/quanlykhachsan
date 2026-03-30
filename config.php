<?php

define('DB_HOST','localhost');
define('DB_NAME','royal_db');
define('DB_USER','root');
define('DB_PASS','');


// Base URL for links. When running from a subfolder on localhost,
// set this to the folder path (including leading and trailing slash).
// Example: '/Thực tập chuyên ngành/'
define('BASE_URL', '/Thực tập chuyên ngành/');

try {
    $pdo = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=utf8mb4", DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (Exception $e) {
    die('Database connection failed: ' . $e->getMessage());
}
