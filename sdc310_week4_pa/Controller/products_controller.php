<?php

require_once('../Model/database.php');

function get_products() {

    global $conn;

    $sql = "SELECT * FROM products";

    $result = mysqli_query($conn, $sql);

    return $result;
}

?>