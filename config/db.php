<?php
/**
 * Database connection (sanitized for public repo)
 * Configure via environment variables:
 *   DB_HOST, DB_USER, DB_PASS, DB_NAME
 */
$DB_HOST = getenv('DB_HOST') ?: 'localhost';
$DB_USER = getenv('DB_USER') ?: '';
$DB_PASS = getenv('DB_PASS') ?: '';
$DB_NAME = getenv('DB_NAME') ?: 'videoclub';

if ($DB_USER === '' || $DB_NAME === '') {
    die('Database credentials not configured. Set DB_HOST, DB_USER, DB_PASS, DB_NAME.');
}

$con = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);

if ($con->connect_error) {
    die('Database connection error.');
}

$con->set_charset('utf8mb4');
