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

echo json_encode([
    "status" => "success",
    "student_summary" => [
        "student_guid" => "demo-student",
        "admission_number" => "ADM-2026-001",
        "student_name" => "Demo Student",
        "class_name" => "Grade 5",
        "total_fee_amount" => 5000,
        "paid_amount" => 5000,
        "due_amount" => 0,
        "next_due_date" => null
    ],
    "pending_fees" => [],
    "fee_structure" => [
        ["fee_name" => "Tuition Fee", "frequency" => "Monthly", "amount" => 500],
        ["fee_name" => "Transport Fee", "frequency" => "Monthly", "amount" => 100]
    ],
    "transactions" => [
        [
            "id" => 1,
            "request_id" => 101,
            "description" => "Tuition Fee - May",
            "payment_date" => "2026-05-01 10:00:00",
            "amount" => 500,
            "mode" => "Online",
            "status" => "Paid"
        ]
    ]
], JSON_PRETTY_PRINT);
exit;
