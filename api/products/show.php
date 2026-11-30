<?php

require_once "../../inc/config.php";

RequestMethod('get');
$uri = explode("/",$_SERVER['REQUEST_URI']);
$id = end($uri)??null;

if(!$id || !is_numeric($id)){
    apiResponse("missing required parametars", null, 400);
}

$query = "SELECT * FROM products WHERE id = $id";
$result = mysqli_query($conn,$query);
$product = mysqli_fetch_assoc($result);
if(empty($product)){
    apiResponse('Post Not found' , $product , 404);
}
apiResponse('Post retrieved successfully ' , $product , 200);
?>