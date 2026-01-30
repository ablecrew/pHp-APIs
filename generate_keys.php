<?php
$config = [
    "private_key_bits" => 2048,
    "private_key_type" => OPENSSL_KEYTYPE_RSA,
];

// Generate a new private (and public) key pair
$res = openssl_pkey_new($config);

// Export the private key to file
openssl_pkey_export($res, $privateKey);
file_put_contents(__DIR__ . '/config/private.pem', $privateKey);

// Extract the public key and save to file
$details = openssl_pkey_get_details($res);
file_put_contents(__DIR__ . '/config/public.pem', $details['key']);

echo "Keys generated successfully!\n";