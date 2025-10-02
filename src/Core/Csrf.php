<?php

namespace Core;

class Csrf
{
    private const TOKEN_NAME = '_csrf_token';
    
    public static function token(): string
    {
        if (!isset($_SESSION[self::TOKEN_NAME])) {
            $_SESSION[self::TOKEN_NAME] = bin2hex(random_bytes(32));
        }
        return $_SESSION[self::TOKEN_NAME];
    }
    
    public static function check(?string $token): bool
    {
        if (!$token || !isset($_SESSION[self::TOKEN_NAME])) {
            return false;
        }
        
        return hash_equals($_SESSION[self::TOKEN_NAME], $token);
    }
    
    public static function regenerate(): void
    {
        $_SESSION[self::TOKEN_NAME] = bin2hex(random_bytes(32));
    }
}
