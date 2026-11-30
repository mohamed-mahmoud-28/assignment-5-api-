<?php

require_once "../../inc/config.php";

requestMethod("PUT");

$data = json_decode(file_get_contents('php://input'), true);

if (!is_array($data)) {
    $data = $_POST;
}

$id = $data['id'] ?? null;
$name = $data['name'] ?? null;
$phone = $data['phone'] ?? null;
$email = $data['email'] ?? null;
$birth_date = $data['birth_date'] ?? null;

if (empty($id)) {
    apiResponse('id is required', null, 422);
}

if (empty($name)) {
    apiResponse('name is required', null, 422);
}

if (empty($phone)) {
    apiResponse('phone is required', null, 422);
}

if (empty($email)) {
    apiResponse('email is required', null, 422);
}

if (empty($birth_date)) {
    apiResponse('birth_date is required', null, 422);
}

$id = (int) $id;

$name = mysqli_real_escape_string($conn, $name);
$phone = mysqli_real_escape_string($conn, $phone);
$email = mysqli_real_escape_string($conn, $email);
$birth_date = mysqli_real_escape_string($conn, $birth_date);

$query = "SELECT * FROM supplier WHERE id = $id";
$result = mysqli_query($conn, $query);

if (!$result) {
    apiResponse('Failed to retrieve supplier', null, 500);
}

if (mysqli_num_rows($result) == 0) {
    apiResponse('Supplier not found', null, 404);
}

$query = "UPDATE supplier SET
            name = '$name',
            phone = '$phone',
            email = '$email',
            birth_date = '$birth_date'
          WHERE id = $id";

$result = mysqli_query($conn, $query);

if ($result) {
    $query = "SELECT * FROM supplier WHERE id = $id";
    $result = mysqli_query($conn, $query);
    $supplier = mysqli_fetch_assoc($result);

    apiResponse('Supplier updated successfully', $supplier, 200);
} else {
    apiResponse('Failed to update supplier', null, 500);
}

?>