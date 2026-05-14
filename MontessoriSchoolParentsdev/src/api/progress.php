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
    "status" => true,
    "student" => [
        "guid" => "demo-student",
        "name" => "Demo Student",
        "class" => "Grade 5",
        "avatar" => null
    ],
    "stats" => [
        "overall_progress" => 85,
        "attendance" => 92,
        "task_completion" => 90
    ],
    "attendance_performance" => [
        "total_days" => 100,
        "present_days" => 92,
        "absent_days" => 8,
        "percentage" => 92,
        "stars" => 4
    ],
    "attendance_timeline" => [
        ["month" => "Jan 2026", "progress" => 90],
        ["month" => "Feb 2026", "progress" => 95],
        ["month" => "Mar 2026", "progress" => 85],
        ["month" => "Apr 2026", "progress" => 98]
    ],
    "subjects" => [
        [
            "guid" => "act-1",
            "name" => "Math Basics",
            "rating" => 5,
            "progress" => 100,
            "completed" => true,
            "remarks" => "Excellent",
            "skills" => ["Addition", "Subtraction"],
            "date" => "2026-05-10"
        ]
    ],
    "activities" => [],
    "timeline" => [
        ["month" => "Jan 2026", "progress" => 80],
        ["month" => "Feb 2026", "progress" => 85],
        ["month" => "Mar 2026", "progress" => 88],
        ["month" => "Apr 2026", "progress" => 90]
    ]
]);
exit;
