<?php

require_once __DIR__ . '/core/Database.php';

use Core\Database;

try {
    $db = Database::getInstance()->getConnection();

    // 1. إنشاء جدول الإعدادات (Settings)
    $sql_settings = "
    CREATE TABLE IF NOT EXISTS `settings` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
        `value` text COLLATE utf8mb4_unicode_ci,
        `group` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT 'general',
        `created_at` timestamp NULL DEFAULT current_timestamp(),
        `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
        PRIMARY KEY (`id`),
        UNIQUE KEY `unique_key` (`key`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ";
    $db->exec($sql_settings);
    echo "تم إنشاء جدول الإعدادات.<br>";

    // 2. إضافة إعدادات افتراضية
    $default_settings = [
        ['site_name', 'نظام الأساس الذكي', 'general'],
        ['site_description', 'هذا هو الوصف الافتراضي لمشروعك الجديد المعتمد على هيكل PHP Core.', 'general'],
        ['contact_email', 'admin@example.com', 'contact'],
        ['contact_phone', '+966 500 000 000', 'contact'],
        ['footer_text', 'جميع الحقوق محفوظة © ' . date('Y'), 'general'],
        ['maintenance_mode', '0', 'system'],
        ['primary_color', '#6366f1', 'appearance'],
        ['social_facebook', 'https://facebook.com', 'social'],
        ['social_twitter', 'https://twitter.com', 'social'],
        ['social_instagram', 'https://instagram.com', 'social']
    ];

    $stmt = $db->prepare("INSERT IGNORE INTO settings (`key`, `value`, `group`) VALUES (?, ?, ?)");
    foreach ($default_settings as $setting) {
        $stmt->execute($setting);
    }
    echo "تم إضافة الإعدادات الافتراضية.<br>";

    // 3. إضافة صلاحيات جديدة للإعدادات
    $stmt_perm = $db->prepare("INSERT IGNORE INTO permissions (name, display_name, module) VALUES (?, ?, ?)");
    $stmt_perm->execute(['manage_settings', 'إدارة إعدادات النظام', 'settings']);
    
    // ربط الصلاحية بالمدير
    $admin_role_id = $db->query("SELECT id FROM roles WHERE name = 'admin'")->fetchColumn();
    $perm_id = $db->query("SELECT id FROM permissions WHERE name = 'manage_settings'")->fetchColumn();
    
    if ($admin_role_id && $perm_id) {
        $stmt_link = $db->prepare("INSERT IGNORE INTO role_permission (role_id, permission_id) VALUES (?, ?)");
        $stmt_link->execute([$admin_role_id, $perm_id]);
    }

    echo "<b>إعادة تهيئة مديول الإعدادات اكتملت!</b>";

} catch (Exception $e) {
    echo "حدث خطأ: " . $e->getMessage();
}
