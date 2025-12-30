<?php
// MySQLi connection shared by the app (register/login/dashboard)
$host = 'localhost';
$db   = 'herald_db';
$user = 'root';
$pass = '';

$mysqli = new mysqli($host, $user, $pass, $db);

if ($mysqli->connect_errno) {
    http_response_code(500);
    die('Database connection failed: ' . $mysqli->connect_error);
}
?>
