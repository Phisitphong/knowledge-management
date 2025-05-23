<?php

// class PasswordCrypto
// {
//     private const METHOD = 'aes-256-cbc';
//     private const SECRET_KEY = 'your-very-secret-key'; // ควรเก็บในไฟล์ .env
//     private const IV = '1234567890123456'; // ความยาวต้อง 16 ตัวอักษร

//     public static function encrypt($password)
//     {
//         return openssl_encrypt($password, self::METHOD, self::SECRET_KEY, 0, self::IV);
//     }

//     public static function decrypt($encrypted)
//     {
//         return openssl_decrypt($encrypted, self::METHOD, self::SECRET_KEY, 0, self::IV);
//     }
// }
