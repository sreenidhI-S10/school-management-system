<?php
error_reporting(0);
ini_set('display_errors', 0);
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Content-Type: application/json");
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') exit;

require_once "functions.php";

sendResponse("success", "Parent dashboard loaded", [
    "student" => [
        "name" => "Demo Student",
        "nickname" => "Demo Learner",
        "class" => "Grade 5",
        "teacher" => "Sarah Mitchell",
        "avatar" => null,
    ],
    "attendance" => 92,
    "fees" => "Paid",
    "next_due" => null,
    "progress" => [
        "overall"              => 85,
        "attendance"           => 92,
        "completion"           => 90,
        "avg_rating"           => 4.5,
        "avg_rating_percent"   => 90
    ],
    "activities" => [],
    "events" => []
]);
