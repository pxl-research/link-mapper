<?php
/**
 * Created by PhpStorm.
 * User: stilkin
 * Date: 29/11/17
 * Time: 16:28
 * Source: https://bhoover.com/using-php-openssl_encrypt-openssl_decrypt-encrypt-decrypt-data/
 * Source: https://en.wikipedia.org/wiki/Base64#Variants_summary_table
 */

class Crypto
{
    public static $DB_KEY = 'f/KSK8AIyvjmzM4yD5ul9uBeJJpjPBQTIVY2nKNwgMc='; // TODO: move somewhere else?

    public static $METHOD_AES = 'aes-256-cbc';
    public static $SEPARATOR = ']['; // base64-safe separator

    /**
     * @param int $size in bytes
     * @return string base64 encoded random key
     */
    public static function generateKey($size = 32)
    {
        $randomBytes = openssl_random_pseudo_bytes($size);
        return base64_encode($randomBytes);
    }

    public static function encrypt($plain_msg, $key)
    {
        $enc_key = base64_decode($key); // get key
        $cypher_length = openssl_cipher_iv_length(Crypto::$METHOD_AES);
        $iv = openssl_random_pseudo_bytes($cypher_length); // generate random iv
        $enc_payload = openssl_encrypt($plain_msg, Crypto::$METHOD_AES, $enc_key, 0, $iv); // encrypt using key and iv
        $body = base64_encode($enc_payload) . Crypto::$SEPARATOR . base64_encode($iv); // append iv for decryption
        return $body;
    }

    public static function decrypt($message, $key)
    {
        $enc_key = base64_decode($key); // get key
        list($enc_payload, $iv) = explode(Crypto::$SEPARATOR, $message, 2); // separate data from iv
        $enc_payload = base64_decode($enc_payload); // get body
        $iv = base64_decode($iv); // get iv
        return openssl_decrypt($enc_payload, Crypto::$METHOD_AES, $enc_key, 0, $iv); // decrypt
    }
}