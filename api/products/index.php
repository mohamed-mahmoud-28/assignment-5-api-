<?php

require_once "../../inc/config.php";

RequestMethod('get');
$query = "SELECT * FROM products";
$result = mysqli_query($conn,$query);
$products = mysqli_fetch_all($result,MYSQLI_ASSOC);
apiResponse('Products retrieved successfully ' , $products , 200);
?>