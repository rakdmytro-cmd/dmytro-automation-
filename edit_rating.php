<?php
require 'db.php';

if (empty($_SESSION['user']) || $_SESSION['user']['role'] !== 'teacher') {
    exit("forbidden");
}

$id = (int)$_POST['id'];
$rating = (int)$_POST['rating'];

if ($rating<1 || $rating>12) exit("error");

mysqli_query($conn, "UPDATE proggres SET rating=$rating WHERE ID_rating=$id");
echo "ok";
