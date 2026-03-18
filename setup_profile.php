<?php

require_once __DIR__ . '/core/Database.php';

use Core\Database;

try {
    $db = Database::getInstance()->getConnection();

    // 1. إضافة عمود الصورة الشخصية (avatar) لجدول المستخدمين
    $sql_avatar = "ALTER TABLE `users` ADD COLUMN IF NOT EXISTS `avatar` VARCHAR(255) DEFAULT NULL AFTER `email`";
    $db->exec($sql_avatar);
    echo "تم تحديث جدول المستخدمين (إضافة حقل الصورة).<br>";

    // 2. إنشاء مجلد لرفع الصور
    $uploadDir = __DIR__ . '/public/uploads/avatars';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
        echo "تم إنشاء مجلد رفع الصور.<br>";
    }

    echo "<b>إعداد مديول الملف الشخصي اكتمل!</b>";

} catch (Exception $e) {
    echo "حدث خطأ: " . $e->getMessage();
}
