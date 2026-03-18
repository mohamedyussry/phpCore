<?php

require_once __DIR__ . '/core/Database.php';

use Core\Database;

try {
    $db = Database::getInstance()->getConnection();

    // 1. إنشاء جدول سجل النشاطات (Activity Logs)
    $sql_activity = "
    CREATE TABLE IF NOT EXISTS `activity_logs` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `user_id` int(11) DEFAULT NULL,
        `action` varchar(255) NOT NULL,
        `description` text,
        `module` varchar(100) DEFAULT NULL,
        `ip_address` varchar(45) DEFAULT NULL,
        `user_agent` text,
        `created_at` timestamp NULL DEFAULT current_timestamp(),
        PRIMARY KEY (`id`),
        KEY `idx_user` (`user_id`),
        KEY `idx_action` (`action`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ";
    $db->exec($sql_activity);
    echo "تم إنشاء جدول سجل النشاطات.<br>";

    // 2. إضافة صلاحيات جديدة لسجلات النشاطات والأخطاء
    $stmt_perm = $db->prepare("INSERT IGNORE INTO permissions (name, display_name, module) VALUES (?, ?, ?)");
    $stmt_perm->execute(['view_activity_logs', 'عرض سجل النشاطات', 'logs']);
    $stmt_perm->execute(['view_error_logs', 'عرض سجل الأخطاء', 'logs']);
    
    // ربط الصلاحيات بالمدير
    $admin_role_id = $db->query("SELECT id FROM roles WHERE name = 'admin'")->fetchColumn();
    
    if ($admin_role_id) {
        $stmt_link = $db->prepare("INSERT IGNORE INTO role_permission (role_id, permission_id) VALUES (?, ?)");
        
        $perms = ['view_activity_logs', 'view_error_logs'];
        foreach ($perms as $pName) {
            $pId = $db->query("SELECT id FROM permissions WHERE name = '$pName'")->fetchColumn();
            if ($pId) {
                $stmt_link->execute([$admin_role_id, $pId]);
            }
        }
    }

    echo "<b>إعداد سجلات النشاطات اكتمل!</b>";

} catch (Exception $e) {
    echo "حدث خطأ: " . $e->getMessage();
}
