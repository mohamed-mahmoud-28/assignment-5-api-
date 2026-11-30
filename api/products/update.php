<?php

require_once "../../inc/config.php";

requestMethod("PUT");

// Get Data
$data = json_decode(file_get_contents('php://input'), true);

if (!is_array($data)) {
    $data = $_POST;
}

$id = $data['id'] ?? null;
$name = $data['name'] ?? null;
$code = $data['code'] ?? null;
$description = $data['description'] ?? null;
$price = $data['price'] ?? null;
$supplier_id = $data['supplier_id'] ?? null;

// Check Required Data
if (empty($id)) {
    apiResponse('id is required', null, 422);
}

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

// Check Product
$id = (int) $id;

$query = "SELECT * FROM products WHERE id = $id";
$result = mysqli_query($conn, $query);

if (!$result || mysqli_num_rows($result) == 0) {
    apiResponse('Product not found', null, 404);
}

$oldProduct = mysqli_fetch_assoc($result);

// Keep Old Image
$imgName = $oldProduct['image'];
$newImagePath = null;
$oldImagePath = null;

// Image Upload
if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {

    $image = $_FILES['image'];

    $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];

    $extension = strtolower(
        pathinfo($image['name'], PATHINFO_EXTENSION)
    );

    if (!in_array($extension, $allowedExtensions)) {
        apiResponse('Invalid image type', null, 422);
    }

    // Check Real Image
    if (getimagesize($image['tmp_name']) === false) {
        apiResponse('Invalid image file', null, 422);
    }

    // Upload Directory
    $uploadPath = __DIR__ . "/../../uploads/products/";

    if (!is_dir($uploadPath)) {
        mkdir($uploadPath, 0777, true);
    }

    // Generate New Image Name
    $imgName = time() . '_' . uniqid() . '.' . $extension;

    $newImagePath = $uploadPath . $imgName;

    if (!move_uploaded_file($image['tmp_name'], $newImagePath)) {
        apiResponse('Failed to upload image', null, 500);
    }

    // Old Image Path
    if (!empty($oldProduct['image'])) {
        $oldImagePath = $uploadPath . basename($oldProduct['image']);
    }
}

// Escape Data
$name = mysqli_real_escape_string($conn, $name);
$code = mysqli_real_escape_string($conn, $code);
$description = mysqli_real_escape_string($conn, $description);
$price = mysqli_real_escape_string($conn, $price);
$supplier_id = (int) $supplier_id;
$imgName = mysqli_real_escape_string($conn, $imgName);

// Update Product
$query = "UPDATE products SET
            name = '$name',
            code = '$code',
            description = '$description',
            price = '$price',
            supplier_id = $supplier_id,
            image = '$imgName'
          WHERE id = $id";

$result = mysqli_query($conn, $query);

if ($result) {

    // Delete Old Image After Successful Update
    if (
        $newImagePath !== null &&
        $oldImagePath !== null &&
        file_exists($oldImagePath)
    ) {
        unlink($oldImagePath);
    }

    // Get Updated Product
    $query = "SELECT * FROM products WHERE id = $id";
    $result = mysqli_query($conn, $query);

    $product = mysqli_fetch_assoc($result);

    apiResponse('Product updated successfully', $product, 200);

} else {

    // Delete New Image If Update Failed
    if ($newImagePath !== null && file_exists($newImagePath)) {
        unlink($newImagePath);
    }

    apiResponse('Failed to update product', null, 500);

}

?>