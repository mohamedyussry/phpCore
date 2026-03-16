<?php

namespace Core;

class Auth {
    public static function login($user) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_role'] = $user['role'];
        $_SESSION['user_name'] = $user['name'];
        session_regenerate_id(true);
    }

    public static function logout() {
        session_unset();
        session_destroy();
    }

    public static function check() {
        return isset($_SESSION['user_id']);
    }

    public static function user() {
        if (self::check()) {
            return [
                'id' => $_SESSION['user_id'],
                'role' => $_SESSION['user_role'],
                'name' => $_SESSION['user_name']
            ];
        }
        return null;
    }

    public static function role() {
        return $_SESSION['user_role'] ?? null;
    }

    public static function isAdmin() {
        return self::role() === 'admin';
    }

    public static function isMarketer() {
        return self::role() === 'marketer';
    }

    public static function isSupplier() {
        return self::role() === 'supplier';
    }
}
