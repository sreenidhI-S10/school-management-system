<?php
// DO NOT display errors to avoid corrupting JSON output
ini_set('display_errors', 0);
error_reporting(0);
header("Content-Type: application/json; charset=UTF-8");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    header("Access-Control-Allow-Origin: *");
    header("Access-Control-Allow-Methods: POST, OPTIONS");
    header("Access-Control-Allow-Headers: Content-Type, Authorization");
    exit;
}

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Access-Control-Allow-Methods: POST");

require_once "config.php";
require_once "functions.php";
require_once "vendor/autoload.php";

use Firebase\JWT\JWT;

/* ---------------- INPUT ---------------- */

$raw = file_get_contents("php://input");
$input = json_decode($raw, true);
if (!is_array($input)) {
    $input = $_POST;
}

$login_id = isset($input['login_id']) ? secureInput($input['login_id']) : null;
$password = $input['password'] ?? null;

if (!$login_id || !$password) {
    http_response_code(400);
    sendResponse("error", "login_id and password are required");
}

/* ---------------- FIND USER IN NEW SCHEMA ---------------- */

// We check the new `users` table instead of the old `parent_crud`
$sql = "SELECT u.*, p.id as parent_id FROM users u LEFT JOIN parents p ON p.user_id = u.id WHERE (u.email = ? OR u.phone = ?) AND u.is_active = 1 LIMIT 1";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $login_id, $login_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    http_response_code(401);
    sendResponse("error", "Invalid credentials");
}

$user = $result->fetch_assoc();

/* ---------------- PASSWORD CHECK ---------------- */

$isValid = false;
if ($user['password'] === $password) { // Plaintext check for demo data
    $isValid = true;
} else if (password_verify($password, $user['password'])) { // Bcrypt check
    $isValid = true;
} else {
    // Suppress warning if legacy decrypt fails
    if (function_exists('decryptPassword') && @decryptPassword($user['password']) === $password) {
        $isValid = true;
    }
}

if (!$isValid) {
    http_response_code(401);
    sendResponse("error", "Incorrect password");
}

/* ---------------- FETCH STUDENTS ---------------- */

$students = [];

if ($user['parent_id']) {
    // Check new `students` table
    $stuSql = "
        SELECT 
            id as guid,
            first_name,
            last_name,
            class_id as class_guid
        FROM students
        WHERE parent_id = ?
          AND is_active = 1
        ORDER BY first_name ASC
    ";

    $stuStmt = $conn->prepare($stuSql);
    $stuStmt->bind_param("i", $user['parent_id']);
    $stuStmt->execute();
    $stuResult = $stuStmt->get_result();

    while ($row = $stuResult->fetch_assoc()) {
        $students[] = [
            "guid" => (string)$row['guid'],
            "name" => trim($row['first_name'] . " " . $row['last_name']),
            "class_guid" => (string)$row['class_guid']
        ];
    }
}

// Fallback if no students are found to prevent React frontend crash (only for parents)
if ($user['role'] === 'parent' && empty($students)) {
    $students[] = [
        "guid" => "demo-student-guid",
        "name" => "Demo Student",
        "class_guid" => "demo-class-guid"
    ];
}

/* ---------------- JWT ---------------- */

$payload = [
    "guid" => (string)$user['id'],
    "role" => $user['role'],
    "iat"  => time(),
    "exp"    => time() + $jwt_expiry
];

$token = JWT::encode($payload, $jwt_secret, $jwt_algorithm);

/* ---------------- RESPONSE ---------------- */

$mappedUser = [
    "guid" => (string)$user['id'],
    "name" => $user['name'],
    "email" => $user['email'],
    "mobile" => $user['phone'],
    "role" => $user['role']
];

sendResponse("success", "Login successful", [
    "token" => $token,
    "user" => $mappedUser,
    "students" => $students
]);
