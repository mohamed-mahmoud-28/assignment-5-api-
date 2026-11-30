<?php

require_once "../../inc/config.php";

requestMethod("DELETE");

$data = json_decode(file_get_contents('php://input'), true);

if (!is_array($data)) {
    $data = $_POST;
}

$id = $data['id'] ?? $_GET['id'] ?? null;

if (empty($id)) {
    apiResponse('id is required', null, 422);
}

$id = (int) $id;

// Check Supplier
$query = "SELECT * FROM supplier WHERE id = $id";
$result = mysqli_query($conn, $query);

if (!$result || mysqli_num_rows($result) == 0) {
    apiResponse('Supplier not found', null, 404);
}

// Check Related Products
$query = "SELECT COUNT(*) AS total
          FROM products
          WHERE supplier_id = $id";

$result = mysqli_query($conn, $query);
$products = mysqli_fetch_assoc($result);

if ($products['total'] > 0) {
    apiResponse(
        'Cannot delete supplier because it has related products',
        [
            'related_products' => $products['total']
        ],
        409
    );
}

// Delete Supplier
$query = "DELETE FROM supplier WHERE id = $id";
$result = mysqli_query($conn, $query);

if ($result) {

    apiResponse('Supplier deleted successfully', [
        'id' => $id
    ], 200);

} else {

    apiResponse('Failed to delete supplier', null, 500);

}

?>