<?php

require_once __DIR__ . '/core/Database.php';

use Core\Database;

try {
    $db = Database::getInstance()->getConnection();

    // 1. إنشاء جدول اللغات (languages)
    $sql_langs = "
    CREATE TABLE IF NOT EXISTS `languages` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `name` varchar(100) NOT NULL,
        `code` varchar(10) NOT NULL,
        `direction` enum('rtl','ltr') DEFAULT 'rtl',
        `is_default` tinyint(1) DEFAULT 0,
        `status` tinyint(1) DEFAULT 1,
        `created_at` timestamp NULL DEFAULT current_timestamp(),
        PRIMARY KEY (`id`),
        UNIQUE KEY `unique_code` (`code`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ";
    $db->exec($sql_langs);
    echo "تم إنشاء جدول اللغات.<br>";

    // 2. إنشاء جدول الترجمات (translations)
    $sql_trans = "
    CREATE TABLE IF NOT EXISTS `translations` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `lang_id` int(11) NOT NULL,
        `key` varchar(255) NOT NULL,
        `value` text,
        PRIMARY KEY (`id`),
        UNIQUE KEY `unique_trans` (`lang_id`, `key`),
        CONSTRAINT `fk_lang` FOREIGN KEY (`lang_id`) REFERENCES `languages` (`id`) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ";
    $db->exec($sql_trans);
    echo "تم إنشاء جدول الترجمات.<br>";

    // 3. إضافة اللغات الافتراضية
    $stmt = $db->prepare("INSERT IGNORE INTO languages (name, code, direction, is_default) VALUES (?, ?, ?, ?)");
    $stmt->execute(['العربية', 'ar', 'rtl', 1]);
    $stmt->execute(['English', 'en', 'ltr', 0]);
    
    $ar_id = $db->query("SELECT id FROM languages WHERE code = 'ar'")->fetchColumn();
    $en_id = $db->query("SELECT id FROM languages WHERE code = 'en'")->fetchColumn();

    // 4. استيراد الترجمات الأساسية من الملفات الحالية إلى قاعدة البيانات (Migration)
    function migrateLangs($db, $langId, $filePath) {
        if (!file_exists($filePath)) return;
        $translations = require $filePath;
        $stmt = $db->prepare("INSERT IGNORE INTO translations (lang_id, `key`, `value`) VALUES (?, ?, ?)");
        foreach ($translations as $key => $value) {
            $stmt->execute([$langId, $key, $value]);
        }
    }

    migrateLangs($db, $ar_id, __DIR__ . '/app/langs/ar.php');
    migrateLangs($db, $en_id, __DIR__ . '/app/langs/en.php');
    echo "تم استيراد الترجمات بنجاح.<br>";

    // 5. إضافة الصلاحيات
    $stmt_perm = $db->prepare("INSERT IGNORE INTO permissions (name, display_name, module) VALUES (?, ?, ?)");
    $stmt_perm->execute(['manage_languages', 'إدارة اللغات والترجمة', 'languages']);
    
    $admin_role_id = $db->query("SELECT id FROM roles WHERE name = 'admin'")->fetchColumn();
    $perm_id = $db->query("SELECT id FROM permissions WHERE name = 'manage_languages'")->fetchColumn();
    if ($admin_role_id && $perm_id) {
        $db->exec("INSERT IGNORE INTO role_permission (role_id, permission_id) VALUES ($admin_role_id, $perm_id)");
    }

    echo "<b>إعداد مديول إدارة اللغات اكتمل!</b>";

} catch (Exception $e) {
    echo "حدث خطأ: " . $e->getMessage();
}
