<?php
// includes/config.php
error_reporting(E_ALL);
ini_set('display_errors', 1);

define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'awp_db');
define('DB_USER', 'root'); // default WAMP user
define('DB_PASS', '');     // default empty in WAMP; if you set a password put it here

define('BASE_URL', 'http://localhost/awp_project/');
define('UPLOAD_DIR', __DIR__ . '/../uploads/');
