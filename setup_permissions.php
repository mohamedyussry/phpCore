<?php

require_once __DIR__ . '/core/Database.php';

use Core\Database;

try {
    $db = Database::getInstance()->getConnection();

    // 1. إنشاء جدول الأدوار (Roles)
    $sql_roles = "
    CREATE TABLE IF NOT EXISTS `roles` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
        `display_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
        `description` text COLLATE utf8mb4_unicode_ci,
        `created_at` timestamp NULL DEFAULT current_timestamp(),
        PRIMARY KEY (`id`),
        UNIQUE KEY `name` (`name`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ";
    $db->exec($sql_roles);
    echo "تم إنشاء جدول الأدوار.<br>";

    // 2. إنشاء جدول الصلاحيات (Permissions)
    $sql_permissions = "
    CREATE TABLE IF NOT EXISTS `permissions` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
        `display_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
        `module` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT 'general',
        `created_at` timestamp NULL DEFAULT current_timestamp(),
        PRIMARY KEY (`id`),
        UNIQUE KEY `name` (`name`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ";
    $db->exec($sql_permissions);
    echo "تم إنشاء جدول الصلاحيات.<br>";

    // 3. جدول الربط بين الأدوار والصلاحيات (Role-Permission Mapping)
    $sql_role_permission = "
    CREATE TABLE IF NOT EXISTS `role_permission` (
        `role_id` int(11) NOT NULL,
        `permission_id` int(11) NOT NULL,
        PRIMARY KEY (`role_id`, `permission_id`),
        FOREIGN KEY (`role_id`) REFERENCES roles(`id`) ON DELETE CASCADE,
        FOREIGN KEY (`permission_id`) REFERENCES permissions(`id`) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ";
    $db->exec($sql_role_permission);
    echo "تم إنشاء جدول الربط بين الأدوار والصلاحيات.<br>";

    // 4. تعديل جدول المستخدمين لربطه بالأدوار
    // سأقوم بإضافة عمود role_id بدلاً من الـ role النصي القديم
    $check_column = $db->query("SHOW COLUMNS FROM `users` LIKE 'role_id'");
    if (!$check_column->fetch()) {
        $db->exec("ALTER TABLE `users` ADD `role_id` int(11) DEFAULT NULL AFTER `role` ");
        $db->exec("ALTER TABLE `users` ADD FOREIGN KEY (`role_id`) REFERENCES roles(`id`) ON DELETE SET NULL");
        echo "تم إضافة عمود role_id لجدول المستخدمين.<br>";
    }

    // 5. إضافة بيانات افتراضية
    
    // الأدوار
    $roles_data = [
        ['admin', 'مدير النظام', 'صلاحيات كاملة للمشروع'],
        ['marketer', 'مسوق', 'إدارة التسويق فقط'],
        ['supplier', 'مورد', 'إدارة المنتجات والطلبات'],
        ['user', 'مستخدم', 'صلاحيات محدودة للعملاء']
    ];
    $stmt_role = $db->prepare("INSERT IGNORE INTO roles (name, display_name, description) VALUES (?, ?, ?)");
    foreach ($roles_data as $r) $stmt_role->execute($r);

    // الصلاحيات
    $permissions_data = [
        ['manage_users', 'إدارة المستخدمين', 'users'],
        ['view_users_list', 'عرض قائمة المستخدمين', 'users'],
        ['manage_roles', 'إدارة الصلاحيات والأدوار', 'roles'],
        ['view_dashboard', 'عرض لوحة التحكم', 'dashboard'],
        ['manage_settings', 'إدارة إعدادات النظام', 'settings']
    ];
    $stmt_permission = $db->prepare("INSERT IGNORE INTO permissions (name, display_name, module) VALUES (?, ?, ?)");
    foreach ($permissions_data as $p) $stmt_permission->execute($p);

    // ربط المدير بكافة الصلاحيات تلقائياً
    $admin_role_id = $db->query("SELECT id FROM roles WHERE name = 'admin'")->fetchColumn();
    $all_permissions = $db->query("SELECT id FROM permissions")->fetchAll(PDO::FETCH_COLUMN);
    $stmt_link = $db->prepare("INSERT IGNORE INTO role_permission (role_id, permission_id) VALUES (?, ?)");
    foreach ($all_permissions as $pid) $stmt_link->execute([$admin_role_id, $pid]);

    // ربط مستخدم الأدمن الحالي بالرول
    $db->exec("UPDATE users SET role_id = $admin_role_id WHERE email = 'admin@admin.com'");

    echo "<b>إعداد الصلاحيات اكتمل بنجاح!</b>";

} catch (Exception $e) {
    echo "حدث خطأ: " . $e->getMessage();
}
