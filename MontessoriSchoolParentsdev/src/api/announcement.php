<?php
error_reporting(0);
ini_set('display_errors', 0);
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Access-Control-Allow-Methods: GET, OPTIONS");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') exit;

echo json_encode([
    "status" => true,
    "counts" => [
        "upcoming" => 1,
        "expired"  => 0,
        "active"   => 2
    ],
    "announcements" => [
        [
            "id"        => "ann-1",
            "title"     => "Summer Vacation",
            "content"   => "Summer vacation starts from May 20th. Enjoy your holidays!",
            "priority"  => "medium",
            "author"    => "School Admin",
            "date"      => date("Y-m-d"),
            "time"      => "10:00 AM",
            "venue"     => "",
            "attachments" => [],
            "read"      => false,
            "pinned"    => true,
            "views"     => 150,
            "comments"  => 5,
            "deadline"  => "2026-05-20"
        ],
        [
            "id"        => "ann-2",
            "title"     => "Parent-Teacher Meeting",
            "content"   => "We have a meeting scheduled for this Saturday at 9:00 AM.",
            "priority"  => "high",
            "author"    => "Class Teacher",
            "date"      => date("Y-m-d", strtotime("+2 days")),
            "time"      => "09:00 AM",
            "venue"     => "Meeting Hall",
            "attachments" => [],
            "read"      => false,
            "pinned"    => false,
            "views"     => 85,
            "comments"  => 2,
            "deadline"  => date("Y-m-d", strtotime("+2 days"))
        ]
    ]
]);
exit;
