<?php
error_reporting(0);
ini_set('display_errors', 0);
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Access-Control-Allow-Methods: POST, OPTIONS, GET");
header("Content-Type: application/json");
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') exit;

require_once "functions.php";

$action = $_GET['action'] ?? '';

if ($action === 'months') {
    // Attendance.js expects months at the ROOT: res.status && res.months.length
    echo json_encode([
        "status" => true,
        "months" => [
            ["label" => "May 2026", "year" => 2026, "month" => 5]
        ]
    ]);
    exit;
}

// For month action
echo json_encode([
    "status" => true,
    "data" => [
        "year" => 2026,
        "monthIndex" => 4,
        "stats" => ["present" => 20, "absent" => 1, "late" => 0, "leave" => 0, "totalDays" => 21],
        "days" => [
            "1" => "present",
            "2" => "present",
            "3" => "holiday"
        ]
    ]
]);
exit;
