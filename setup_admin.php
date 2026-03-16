<?php

require_once __DIR__ . '/core/Database.php';

use Core\Database;

try {
    $db = Database::getInstance()->getConnection();

    // اإنشاء جدول المستخدمين
    $sql = "
    CREATE TABLE IF NOT EXISTS `users` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
        `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
        `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
        `role` enum('admin','user','marketer','supplier') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'user',
        `created_at` timestamp NULL DEFAULT current_timestamp(),
        `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
        PRIMARY KEY (`id`),
        UNIQUE KEY `email` (`email`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ";

    $db->exec($sql);
    echo "تم إنشاء جدول المستخدمين بنجاح.<br>";

    // التحقق من وجود مدير بالفعل
    $stmt = $db->query("SELECT COUNT(*) FROM users WHERE email = 'admin@admin.com'");
    $count = $stmt->fetchColumn();

    if ($count == 0) {
        // إنشاء مستخدم جديد كمدير
        $password = password_hash('123456', PASSWORD_DEFAULT);
        $insert = "INSERT INTO users (name, email, password, role) VALUES ('مدير النظام', 'admin@admin.com', '$password', 'admin')";
        $db->exec($insert);
        echo "تم إنشاء حساب المدير بنجاح!<br>";
        echo "<b>البريد:</b> admin@admin.com<br>";
        echo "<b>كلمة المرور:</b> 123456<br>";
    } else {
        echo "حساب المدير موجود مسبقاً.<br>";
    }

} catch (Exception $e) {
    echo "حدث خطأ: " . $e->getMessage();
}
