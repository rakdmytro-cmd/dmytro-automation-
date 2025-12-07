<?php
require 'db.php';

if (empty($_SESSION['user']) || $_SESSION['user']['role'] !== 'teacher') {
    exit("forbidden");
}

$id = (int)$_POST['id'];
mysqli_query($conn, "DELETE FROM proggres WHERE ID_rating=$id");
echo "deleted";
