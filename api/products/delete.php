<?php

require_once "../../inc/config.php";

requestMethod("DELETE");

// Get Data
$data = json_decode(file_get_contents('php://input'), true);

if (!is_array($data)) {
    $data = $_POST;
}

$id = $data['id'] ?? null;

// Check ID
if (empty($id)) {
    apiResponse('id is required', null, 422);
}

$id = (int) $id;

// Check Product
$query = "SELECT * FROM products WHERE id = $id";
$result = mysqli_query($conn, $query);

if (!$result || mysqli_num_rows($result) == 0) {
    apiResponse('Product not found', null, 404);
}

$product = mysqli_fetch_assoc($result);

// Delete Product
$query = "DELETE FROM products WHERE id = $id";
$result = mysqli_query($conn, $query);

if ($result) {

    // Delete Product Image
    if (!empty($product['image'])) {

        $uploadPath = __DIR__ . "/../../uploads/products/";

        $imagePath = $uploadPath . basename($product['image']);

        if (file_exists($imagePath)) {
            unlink($imagePath);
        }
    }

    apiResponse('Product deleted successfully', [
        'id' => $id
    ], 200);

} else {

    apiResponse('Failed to delete product. It may be related to other records.', null, 409);

}
?>