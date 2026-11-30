<?php

function apiResponse($message = "success", $data = null, $stauts = 200)
{
    http_response_code($stauts);
    echo json_encode([
        "message" => $message,
        "data" => $data
    ]);
    exit();
}


function RequestMethod($method = "GET"){
    if(isset($_POST['_method'])){
        $validMethod = strtoupper($_POST['_method']);
    }else{
        $validMethod = $_SERVER['REQUEST_METHOD'];
    }

    if($validMethod !== strtoupper($method)){
        apiResponse('Method Not allowed ' , null , 405);
    }
}


?>