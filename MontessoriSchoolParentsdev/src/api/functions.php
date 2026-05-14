<?php

function sendResponse($status, $message, $data = null) {
    echo json_encode([
        "status" => $status,
        "message" => $message,
        "data" => $data
    ]);
    exit;
}

function secureInput($data) {
    return htmlspecialchars(strip_tags($data));
}

function generateGUID() {
    return sprintf(
        '%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
        mt_rand(0, 0xffff), mt_rand(0, 0xffff),
        mt_rand(0, 0xffff),
        mt_rand(0, 0x0fff) | 0x4000,
        mt_rand(0, 0x3fff) | 0x8000,
        mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff)
    );
}

// AES Encryption
function encryptPassword($plaintext) {
    $secret_key = "rootsMontassori_150901";
    $secret_iv  = "rootsMontassori";

    $key = hash("sha256", $secret_key);
    $iv  = substr(hash("sha256", $secret_iv), 0, 16);

    return base64_encode(
        openssl_encrypt($plaintext, "AES-256-CBC", $key, 0, $iv)
    );
}

function decryptPassword($encrypted) {
    $secret_key = "rootsMontassori_150901";
    $secret_iv  = "rootsMontassori";

    $key = hash("sha256", $secret_key);
    $iv  = substr(hash("sha256", $secret_iv), 0, 16);

    return openssl_decrypt(
        base64_decode($encrypted),
        "AES-256-CBC",
        $key,
        0,
        $iv
    );
}
?>
