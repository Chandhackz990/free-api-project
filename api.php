<?php

$valid_token = "123456789";

$token = $_GET['token'] ?? '';
$number = $_GET['number'] ?? '';

if($token !== $valid_token){
    die(json_encode(["error"=>"Invalid Token"]));
}

$data = [
    "9876543210" => ["name"=>"Test User", "city"=>"Delhi"],
    "1234567890" => ["name"=>"Demo User", "city"=>"Mumbai"]
];

if(isset($data[$number])){
    echo json_encode($data[$number]);
} else {
    echo json_encode(["error"=>"Not Found"]);
}
?>
