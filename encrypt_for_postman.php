<?php
require_once("KeyHelper.php");

// Plain password you want to encrypt
$plainPassword = "mypassword123";

// Load RSA keys
$keyHelper = new KeyHelper();

// Encrypt the password using public key
$encryptedPassword = $keyHelper->encryptData($plainPassword);

echo "Plain: " . $plainPassword . PHP_EOL;
echo "Encrypted (Base64): " . $encryptedPassword . PHP_EOL;

// Copy the "Encrypted (Base64)" output into Postman request JSON body
