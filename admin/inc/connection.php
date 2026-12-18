<?php

$envFile = dirname(__DIR__, 2) . '/.env';
$env = is_readable($envFile) ? parse_ini_file($envFile, false, INI_SCANNER_RAW) : [];
$env = is_array($env) ? $env : [];

$dbHost = $env['DB_HOST'] ?? 'localhost';
$dbPort = (int) ($env['DB_PORT'] ?? 3306);
$dbName = $env['DB_NAME'] ?? 'sunsea_certificate';
$dbUser = $env['DB_USER'] ?? 'root';
$dbPass = $env['DB_PASS'] ?? '';

$db = mysqli_connect($dbHost, $dbUser, $dbPass, $dbName, $dbPort);

if (!$db) {
    error_log('Database connection failed: ' . mysqli_connect_error());
    http_response_code(500);
    exit('Database connection failed. Check the database settings.');
}

mysqli_set_charset($db, 'utf8mb4');

?>
