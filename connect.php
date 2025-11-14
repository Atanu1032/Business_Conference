<?php
// connect.php
$host = 'localhost';
$db   = 'business_conference';
$user = 'root';
$pass = ''; // set your MySQL root password if any
$charset = 'utf8mb4';

$mysqli = new mysqli($host, $user, $pass, $db);
if ($mysqli->connect_error) {
    die('Connect Error (' . $mysqli->connect_errno . ') ' . $mysqli->connect_error);
}
$mysqli->set_charset($charset);
?>
