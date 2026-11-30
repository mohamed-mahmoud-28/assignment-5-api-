<?php

require_once "../../inc/config.php";

requestMethod("POST");

$name = $_POST['name'] ?? null;
$code = $_POST['code'] ?? null;
$description = $_POST['description'] ?? null;
$price = $_POST['price'] ?? null;
$supplier_id = $_POST['supplier_id'] ?? null;

// Validation
if (empty($name)) {
    apiResponse('name is required', null, 422);
}

if (empty($code)) {
    apiResponse('code is required', null, 422);
}

if (empty($price)) {
    apiResponse('price is required', null, 422);
}

if (empty($supplier_id)) {
    apiResponse('supplier_id is required', null, 422);
}

// Image Upload
$imgName = null;

if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {

    $image = $_FILES['image'];

    $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];
    $extension = strtolower(pathinfo($image['name'], PATHINFO_EXTENSION));

    if (!in_array($extension, $allowedExtensions)) {
        apiResponse('Invalid image type', null, 422);
    }

    $imgName = time() . '_' . uniqid() . '.' . $extension;

    $uploadPath = "../uploads/products/";

    if (!is_dir($uploadPath)) {
        mkdir($uploadPath, 0777, true);
    }

    if (!move_uploaded_file($image['tmp_name'], $uploadPath . $imgName)) {
        apiResponse('Failed to upload image', null, 500);
    }
}

// Insert Product
$query = "INSERT INTO products
            (name, code, description, price, supplier_id, image)
          VALUES
            ('$name', '$code', '$description', '$price', '$supplier_id', '$imgName')";

$result = mysqli_query($conn, $query);
if ($result) {
    $id = mysqli_insert_id($conn);
    $query = "SELECT * FROM products WHERE id = $id";
    $result = mysqli_query($conn, $query);
    $product = mysqli_fetch_assoc($result);
    apiResponse('Product created successfully', $product, 201);
} else {
    apiResponse('Failed to create product', null, 500);
}
?>