<?php
error_reporting(0);
ini_set('display_errors', 0);
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Access-Control-Allow-Methods: GET, OPTIONS");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

$action = $_GET['action'] ?? '';

if ($action === 'months') {
    echo json_encode([
        "status" => true,
        "data" => [
            "months" => [
                ["label" => "May 2026", "year" => 2026, "month" => 5]
            ]
        ]
    ]);
    exit;
}

echo json_encode([
    "status" => true,
    "data" => [
        "events" => [
            "15" => [
                ["id" => 1, "title" => "Science Fair"],
                ["id" => 2, "title" => "Parent-Teacher Meeting"]
            ]
        ]
    ]
]);
exit;
