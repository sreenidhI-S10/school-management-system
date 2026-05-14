<?php
header("Content-Type: application/json; charset=UTF-8");

// CORS
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    header("Access-Control-Allow-Origin: *");
    header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
    header("Access-Control-Allow-Headers: Content-Type, Authorization");
    exit;
}

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");

// Files
require_once "config.php";
require_once "functions.php";

$method = $_SERVER["REQUEST_METHOD"];
$guid = $_GET["guid"] ?? null;
$input = json_decode(file_get_contents("php://input"), true);

function getFinancialYear() {
    $year = date('Y');
    $month = date('m');

    if ($month <= 3) {
        $start = ($year - 1) % 100;
        $end = $year % 100;
    } else {
        $start = $year % 100;
        $end = ($year + 1) % 100;
    }

    return sprintf("%02d-%02d", $start, $end);
}

/*
|--------------------------------------------------------------------------
|  GET LAST ADMISSION NUMBER
|--------------------------------------------------------------------------
*/
function getLastAdmissionNo($conn) {
    $sql = "SELECT admission_number FROM student_crud 
            WHERE isDelete = 0 ORDER BY id DESC LIMIT 1";

    $res = $conn->query($sql);
    if ($res->num_rows == 0) return null;

    $row = $res->fetch_assoc();
    return $row["admission_number"];
}

function generateNextAdmissionNo($conn) {
    $prefix = "RM";
    $fy = getFinancialYear();
    $last = getLastAdmissionNo($conn);

    if (!$last) {
        $nextNumber = "000001";
    } else {
        // Extract 000001 from RM-000001-24-25
        $parts = explode("-", $last);
        $number = intval($parts[1]);
        $number++;
        $nextNumber = str_pad($number, 6, "0", STR_PAD_LEFT);
    }

    return "$prefix-$nextNumber-$fy";
}


function checkDuplicateParent($email, $mobile, $conn, $ignoreGuid = null) {
    $query = "SELECT guid FROM parent_crud 
              WHERE (email=? OR mobile=?) AND isDelete=0";

    if ($ignoreGuid) {
        $query .= " AND guid != ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("sss", $email, $mobile, $ignoreGuid);
    } else {
        $stmt = $conn->prepare($query);
        $stmt->bind_param("ss", $email, $mobile);
    }

    $stmt->execute();
    $res = $stmt->get_result();

    return $res->num_rows > 0;
}

if ($method === "POST") {

    // Parent Data
    $p_first = secureInput($input["parent_first_name"]);
    $p_last  = secureInput($input["parent_last_name"]);
    $p_occ   = secureInput($input["parent_occupation"]);
    $email   = secureInput($input["email"]);
    $mobile  = secureInput($input["mobile"]);
    $password = encryptPassword($input["password"]);

    // Validate duplicates
    if (checkDuplicateParent($email, $mobile, $conn)) {
        sendResponse("error", "Parent email or mobile already exists");
    }

    $parent_guid = generateGUID();
    $student_guid = generateGUID();
    $admission_number = generateNextAdmissionNo($conn);

    // Insert parent
    $stmt = $conn->prepare("
        INSERT INTO parent_crud 
        (guid, first_name, last_name, occupation, email, mobile, password, createdOn)
        VALUES (?, ?, ?, ?, ?, ?, ?, NOW())
    ");

    $stmt->bind_param(
        "sssssss",
        $parent_guid, $p_first, $p_last, $p_occ,
        $email, $mobile, $password
    );

    if (!$stmt->execute()) {
        sendResponse("error", "Failed to create parent");
    }

    // Student Data
    $first  = secureInput($input["first_name"]);
    $last   = secureInput($input["last_name"]);
    $dob    = $input["date_of_birth"];
    $age    = date_diff(date_create($dob), date_create('today'))->y;
    $gender = secureInput($input["gender"]);
    $blood  = secureInput($input["blood_group"]);

    $class  = json_encode($input["class"] ?? []);
    $photo  = $input["profile_photo"] ?? "";
    $join   = $input["joining_date"];

    // Insert student
    $stmt2 = $conn->prepare("
        INSERT INTO student_crud 
        (guid, parent_guid, admission_number, first_name, last_name, date_of_birth, age,
         gender, blood_group, class, profile_photo, joining_date, createdOn)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
    ");

    $stmt2->bind_param(
        "ssssssisssss",
        $student_guid, $parent_guid, $admission_number,
        $first, $last, $dob, $age, $gender, $blood,
        $class, $photo, $join
    );

    if ($stmt2->execute()) {
        sendResponse("success", "Student Created Successfully", [
            "student_guid" => $student_guid,
            "parent_guid" => $parent_guid,
            "admission_number" => $admission_number
        ]);
    } else {
        sendResponse("error", "Failed to create student");
    }
}

if ($method === "GET" && !$guid) {
    $sql = "
        SELECT s.*, 
               p.first_name AS parent_first, 
               p.last_name AS parent_last,
               p.email AS parent_email,
               p.mobile AS parent_mobile
        FROM student_crud s
        LEFT JOIN parent_crud p ON s.parent_guid = p.guid
        WHERE s.isDelete = 0
        ORDER BY s.id DESC
    ";

    $res = $conn->query($sql);
    $data = [];

    while ($row = $res->fetch_assoc()) {
        $row["class"] = json_decode($row["class"]);
        $data[] = $row;
    }

    sendResponse("success", "Student List", $data);
}


if ($method === "GET" && $guid) {
    $stmt = $conn->prepare("
        SELECT s.*, 
               p.first_name AS parent_first, 
               p.last_name AS parent_last,
               p.email AS parent_email,
               p.mobile AS parent_mobile
        FROM student_crud s
        LEFT JOIN parent_crud p ON s.parent_guid = p.guid
        WHERE s.guid=? AND s.isDelete = 0
    ");

    $stmt->bind_param("s", $guid);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows == 0) sendResponse("error", "Student not found");

    $row = $res->fetch_assoc();
    $row["class"] = json_decode($row["class"]);

    sendResponse("success", "Student Details", $row);
}

if ($method === "PUT" && $guid) {

    // Fetch parent guid
    $stmt = $conn->prepare("SELECT parent_guid FROM student_crud WHERE guid=?");
    $stmt->bind_param("s", $guid);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res->num_rows == 0) sendResponse("error", "Student not found");

    $parent_guid = $res->fetch_assoc()["parent_guid"];

    // Update Parent
    $p_first = secureInput($input["parent_first_name"]);
    $p_last  = secureInput($input["parent_last_name"]);
    $p_occ   = secureInput($input["parent_occupation"]);
    $email   = secureInput($input["email"]);
    $mobile  = secureInput($input["mobile"]);

    if (checkDuplicateParent($email, $mobile, $conn, $parent_guid)) {
        sendResponse("error", "Duplicate parent email/mobile");
    }

    $stmt = $conn->prepare("
        UPDATE parent_crud SET 
        first_name=?, last_name=?, occupation=?, email=?, mobile=?, modifiedOn=NOW()
        WHERE guid=?
    ");

    $stmt->bind_param("ssssss", $p_first, $p_last, $p_occ, $email, $mobile, $parent_guid);
    $stmt->execute();

    // Update Student
    $first  = secureInput($input["first_name"]);
    $last   = secureInput($input["last_name"]);
    $dob    = $input["date_of_birth"];
    $age    = date_diff(date_create($dob), date_create('today'))->y;
    $gender = secureInput($input["gender"]);
    $blood  = secureInput($input["blood_group"]);
    $class  = json_encode($input["class"]);
    $photo  = $input["profile_photo"];
    $join   = $input["joining_date"];

    $stmt2 = $conn->prepare("
        UPDATE student_crud SET
        first_name=?, last_name=?, date_of_birth=?, age=?, gender=?, blood_group=?,
        class=?, profile_photo=?, joining_date=?, modifiedOn=NOW()
        WHERE guid=?
    ");

    $stmt2->bind_param(
        "ssssssssss",
        $first, $last, $dob, $age, $gender, $blood,
        $class, $photo, $join, $guid
    );

    if ($stmt2->execute()) {
        sendResponse("success", "Student Updated Successfully");
    } else {
        sendResponse("error", "Failed to update student");
    }
}

if ($method === "DELETE" && $guid) {
    $stmt = $conn->prepare("UPDATE student_crud SET isDelete=1 WHERE guid=?");
    $stmt->bind_param("s", $guid);

    if ($stmt->execute()) {
        sendResponse("success", "Student Deleted Successfully");
    } else {
        sendResponse("error", "Failed to delete student");
    }
}

?>
