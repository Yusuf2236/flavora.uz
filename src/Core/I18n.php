<?php

namespace Core;

class I18n
{
    private static array $translations = [];
    private static string $currentLang = 'uz';

    public static function load(string $lang = 'uz'): void
    {
        self::$currentLang = $lang;
        
        // Translation files path
        $langFile = __DIR__ . '/../../lang/' . $lang . '.php';
        
        if (file_exists($langFile)) {
            self::$translations = require $langFile;
        } else {
            // Fallback to Uzbek if language file doesn't exist
            if ($lang !== 'uz') {
                $uzLangFile = __DIR__ . '/../../lang/uz.php';
                if (file_exists($uzLangFile)) {
                    self::$translations = require $uzLangFile;
                }
            }
        }
    }

    public static function t(string $key, array $params = []): string
    {
        $translation = self::$translations[$key] ?? $key;
        
        // Replace parameters if any
        if (!empty($params)) {
            foreach ($params as $param => $value) {
                $translation = str_replace(':' . $param, $value, $translation);
            }
        }
        
        return $translation;
    }

    public static function getCurrentLang(): string
    {
        return self::$currentLang;
    }

    public static function getAvailableLanguages(): array
    {
        return ['uz', 'ru', 'en', 'tr', 'kr'];
    }
}
