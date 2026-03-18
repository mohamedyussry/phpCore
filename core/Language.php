<?php

namespace Core;

class Language {
    private static $translations = [];
    private static $currentLocale;
    private static $direction = 'rtl';

    public static function load($locale) {
        self::$currentLocale = $locale;
        
        // 1. Load from DB (Primary)
        try {
            $db = Database::getInstance()->getConnection();
            
            // Get lang info for direction
            $stmt = $db->prepare("SELECT id, direction FROM languages WHERE code = ? AND status = 1 LIMIT 1");
            $stmt->execute([$locale]);
            $lang = $stmt->fetch();
            
            if ($lang) {
                self::$direction = $lang['direction'] ?? 'rtl';
                
                // Get all translations from DB
                $tStmt = $db->prepare("SELECT `key`, `value` FROM translations WHERE lang_id = ?");
                $tStmt->execute([$lang['id']]);
                $dbTrans = $tStmt->fetchAll(\PDO::FETCH_KEY_PAIR);
                if ($dbTrans) {
                    self::$translations = array_merge(self::$translations, $dbTrans);
                }
            }
        } catch (\Exception $e) {
            // If DB fails, fallback entirely to files
        }

        // 2. Load from Files (Backup/Standard)
        $path = dirname(__DIR__) . "/app/langs/{$locale}.php";
        if (file_exists($path)) {
            $fileTranslations = require $path;
            self::$translations = array_merge($fileTranslations, self::$translations); // DB overrides files
        }
    }

    public static function get($key, $default = null) {
        return self::$translations[$key] ?? ($default ?? $key);
    }

    public static function current() {
        return self::$currentLocale ?? 'ar';
    }

    public static function isRtl() {
        return self::$direction === 'rtl';
    }
}

if (!function_exists('__')) {
    function __($key, $default = null) {
        return \Core\Language::get($key, $default);
    }
}
