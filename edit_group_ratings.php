<?php
require 'db.php';

foreach ($_POST as $key => $value) {
    if (strpos($key, 'rating_') === 0) {
        $id = (int) str_replace('rating_', '', $key);
        $rating = (int) $value;
        mysqli_query($conn, "UPDATE proggres SET rating=$rating WHERE ID_rating=$id");
    }
}

echo "OK";