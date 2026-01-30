<?php
header("Content-Type: application/json");

// Correct path to your key inside the "keys" folder
$publicKeyPath = __DIR__ . "/keys/public_key.pem";

if (!file_exists($publicKeyPath)) {
    echo json_encode([
        "status" => "error",
        "message" => "Public key not found",
        "debug_path" => $publicKeyPath,
        "dir_listing" => scandir(__DIR__ . "/keys")
    ]);
    exit;
}

$publicKey = file_get_contents($publicKeyPath);

// Return the key in JSON
echo json_encode([
    "status" => "success",
    "public_key" => $publicKey
]);
