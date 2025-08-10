<?php
// config.php - configuration for admin password and data file
// IMPORTANT: This file contains the password hash for the admin user.
// Password used (temporary): PY*m$41J)dOORH%#JVHm
// If you want to change it later, generate a new hash on the server and replace the value.
$ADMIN_PASSWORD_HASH = '$2b$12$.TR8Z53HktgN6cgLude44eygOfPRFYcB5.6QvukPLqYk211Rgya0e';
$DATA_FILE = __DIR__ . '/data.json';

// production settings - hide errors
ini_set('display_errors', 0);
error_reporting(0);
?>