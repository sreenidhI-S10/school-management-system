<?php
// CORS HEADERS
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

// Fixed host to 127.0.0.1 for local XAMPP
$host = "127.0.0.1";
$user = "root";
$password = "";
$dbname = "schoolnova";
$jwt_secret = "rootsMontassori_150901";  
$jwt_algorithm = "HS256";
$jwt_expiry = 30 * 60; 

$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
    die(json_encode(["status" => "error", "message" => "DB Connection Failed: " . $conn->connect_error]));
}
?>
