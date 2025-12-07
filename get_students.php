<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require 'db.php';

if (!isset($_GET['group_id'])) {
    echo json_encode([]);
    exit;
}

$group_id = intval($_GET['group_id']);

$q = "SELECT ID_student, surename, name 
      FROM student 
      WHERE `group` = $group_id
      ORDER BY surename, name";

$result = mysqli_query($conn, $q);

if (!$result) {
    echo json_encode(["error" => mysqli_error($conn)]);
    exit;
}

$students = [];
while ($row = mysqli_fetch_assoc($result)) {
    $students[] = $row;
}

header('Content-Type: application/json; charset=utf-8');
echo json_encode($students);
