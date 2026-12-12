<?php
// ---- Hosting (techxp.me) settings. The only database on the hosting account is agao2450114. ----
$host = 'localhost';
$dbName = 'agao2450114';
$username = 'agao2450114';
$password = 'Exam2026Pass';

// ---- Local XAMPP settings: comment out the four lines above and use these instead ----
// $host = 'localhost';
// $dbName = 'employee_db';
// $username = 'root';
// $password = '';

// Set to true only while fixing a connection problem, then set it back to false.
$debug = true;

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbName;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
} catch (PDOException $e) {
    if ($debug) {
        exit('Connection failed: ' . $e->getMessage());
    }
    exit('Database connection failed. Check config.php.');
}

// Escape database text before printing it in HTML.
function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

// Return a positive integer ID, or 0 when the value is missing or invalid.
function getRecordId($value) {
    $id = filter_var($value, FILTER_VALIDATE_INT);
    return ($id !== false && $id > 0) ? $id : 0;
}

// Read one trimmed text value from POST (an empty string if missing).
function postValue($name) {
    $value = $_POST[$name] ?? '';
    return is_string($value) ? trim($value) : '';
}

// Character count that also works for non-English text.
function textLength($value) {
    return function_exists('mb_strlen') ? mb_strlen($value, 'UTF-8') : strlen($value);
}
