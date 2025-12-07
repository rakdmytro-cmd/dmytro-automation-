<?php
session_start();

$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'rak';

$conn = mysqli_connect($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if (!$conn) die('Помилка підключення до БД: ' . mysqli_connect_error());

function esc($s)
{
    global $conn;
    return mysqli_real_escape_string($conn, trim($s));
}
?>
