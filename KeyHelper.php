<?php
class KeyHelper {
    private $privateKey;
    private $publicKey;

    public function __construct() {
        // Load keys once when the class is created
        $this->privateKey = file_get_contents(__DIR__ . '/keys/private_key.pem');
        $this->publicKey  = file_get_contents(__DIR__ . '/keys/public_key.pem');
    }

    // Encrypt data using the public key
    public function encryptData($data) {
        openssl_public_encrypt($data, $encryptedData, $this->publicKey);
        return base64_encode($encryptedData); // Encode for storage or transmission
    }

    // Decrypt data using the private key
    public function decryptData($encryptedData) {
        $encryptedData = base64_decode($encryptedData);
        openssl_private_decrypt($encryptedData, $decryptedData, $this->privateKey);
        return $decryptedData;
    }
}
?>
