<?php

namespace Ndtpro\NjScreenshot;

class ScreenshotCrypto
{
    private $passphrase;
    private static $method = 'aes-256-cbc';

    public function __construct($passphrase)
    {
        $this->passphrase = $passphrase;
    }

    public function encrypt($plaintext)
    {
        $key = hash('sha256', $this->passphrase, true);
        return base64_encode(openssl_encrypt($plaintext, static::$method, $key, OPENSSL_RAW_DATA, static::iv()));
    }

    public function decrypt($encrypted)
    {
        $key = hash('sha256', $this->passphrase, true);
        return openssl_decrypt(base64_decode($encrypted), static::$method, $key, OPENSSL_RAW_DATA, static::iv());
    }

    private static function iv()
    {
        return chr(0x0) . chr(0x0) . chr(0x0) . chr(0x0) . chr(0x0) . chr(0x0) . chr(0x0) . chr(0x0) . chr(0x0) . chr(0x0) . chr(0x0) . chr(0x0) . chr(0x0) . chr(0x0) . chr(0x0) . chr(0x0);
    }
}
