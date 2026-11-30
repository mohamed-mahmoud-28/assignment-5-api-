<?php

require_once "../../inc/config.php";

requestMethod("GET");

$id = $_GET['id'] ?? null;

if (empty($id)) {
    apiResponse('id is required', null, 422);
}

$id = (int) $id;

$query = "SELECT * FROM supplier WHERE id = $id";
$result = mysqli_query($conn, $query);

if (!$result) {
    apiResponse('Failed to retrieve supplier', null, 500);
}

if (mysqli_num_rows($result) == 0) {
    apiResponse('Supplier not found', null, 404);
}

$supplier = mysqli_fetch_assoc($result);

apiResponse('Supplier retrieved successfully', $supplier, 200);

?>