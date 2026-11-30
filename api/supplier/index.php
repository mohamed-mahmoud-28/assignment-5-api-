<?php

require_once "../../inc/config.php";

requestMethod("GET");

$query = "SELECT * FROM supplier ORDER BY id DESC";
$result = mysqli_query($conn, $query);

if ($result) {
    $suppliers = mysqli_fetch_all($result, MYSQLI_ASSOC);
    apiResponse('Suppliers retrieved successfully', $suppliers, 200);
} else {
    apiResponse('Failed to retrieve suppliers', null, 500);
}

?>
