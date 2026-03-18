<?php

namespace Core;

use App\Models\Role;

class Auth {
    public static function login($user) {
        $roleModel = new Role();
        $role = null;

        if (!empty($user['role_id'])) {
            $role = $roleModel->find($user['role_id']);
        }

        Session::set('user_id', $user['id']);
        Session::set('user_role_id', $user['role_id'] ?? null);
        Session::set('user_role_name', $role ? $role['name'] : ($user['role'] ?? 'user'));
        Session::set('user_name', $user['name']);
        Session::set('user_email', $user['email']);
        Session::set('user_avatar', $user['avatar'] ?? null);
        
        \App\Models\ActivityLog::log('تسجيل دخول', 'قام المستخدم بتسجيل الدخول للنظام', 'الحماية');

        // Load Permissions
        if ($role) {
            $permissions = $roleModel->getPermissions($role['id']);
            $permissionNames = array_column($permissions, 'name');
            Session::set('user_permissions', $permissionNames);
        } else {
            Session::set('user_permissions', []);
        }

        session_regenerate_id(true);
    }

    public static function logout() {
        \App\Models\ActivityLog::log('تسجيل خروج', 'قام المستخدم بتسجيل الخروج من النظام');
        session_unset();
        session_destroy();
    }

    public static function check() {
        return Session::get('user_id') !== null;
    }

    public static function user() {
        if (self::check()) {
            return [
                'id' => Session::get('user_id'),
                'role_id' => Session::get('user_role_id'),
                'role' => Session::get('user_role_name'),
                'name' => Session::get('user_name'),
                'email' => Session::get('user_email'),
                'permissions' => Session::get('user_permissions', [])
            ];
        }
        return null;
    }

    public static function can($permission) {
        $permissions = Session::get('user_permissions', []);
        return in_array($permission, $permissions) || self::isAdmin();
    }

    public static function role() {
        return Session::get('user_role_name');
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
