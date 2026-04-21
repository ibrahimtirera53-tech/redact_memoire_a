<?php

namespace App\Services;

use Jose\Component\KeyManagement\JWKFactory;

class JwtService
{
    public static function getPrivateKey()
    {
        return JWKFactory::createFromKeyFile(
            storage_path('keys/ec-private.pem'),
            null,
            ['use' => 'sig', 'alg' => 'ES256']
        );
    }

    public static function getPublicKey()
    {
        return JWKFactory::createFromKeyFile(
            storage_path('keys/ec-public.pem'),
            null,
            ['use' => 'sig', 'alg' => 'ES256']
        );
    }
}
