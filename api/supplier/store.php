<?php

require_once "../../inc/config.php";

requestMethod("POST");

$data = json_decode(file_get_contents('php://input'), true);

if (!is_array($data)) {
    $data = $_POST;
}

$name = $data['name'] ?? null;
$phone = $data['phone'] ?? null;
$email = $data['email'] ?? null;
$birth_date = $data['birth_date'] ?? null;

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

$name = mysqli_real_escape_string($conn, $name);
$phone = mysqli_real_escape_string($conn, $phone);
$email = mysqli_real_escape_string($conn, $email);
$birth_date = mysqli_real_escape_string($conn, $birth_date);

$query = "INSERT INTO supplier (name, phone, email, birth_date)
          VALUES ('$name', '$phone', '$email', '$birth_date')";

$result = mysqli_query($conn, $query);

if ($result) {
    $id = mysqli_insert_id($conn);

    $query = "SELECT * FROM supplier WHERE id = $id";
    $result = mysqli_query($conn, $query);
    $supplier = mysqli_fetch_assoc($result);

    apiResponse('Supplier created successfully', $supplier, 201);
} else {
    apiResponse('Failed to create supplier', null, 500);
}

?>