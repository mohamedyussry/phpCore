<?php

namespace App\Controllers\Admin;

use Core\Controller;
use Core\Auth;
use Core\Request;
use Core\Session;
use App\Models\User;
use App\Models\Role;

class UserController extends Controller {
    public function __construct() {
        parent::__construct();
        if (!Auth::check() || !Auth::isAdmin()) {
            $this->response->redirect('/login');
        }
    }

    public function index() {
        if (!Auth::can('manage_users') && !Auth::can('view_users_list')) {
            Session::flash('error', 'ليس لديك صلاحية لعرض المستخدمين');
            return $this->response->redirect('/admin/dashboard');
        }

        $userModel = new User();
        // Join with roles table
        $sql = "SELECT users.*, roles.display_name as role_name 
                FROM users 
                LEFT JOIN roles ON users.role_id = roles.id";
        $stmt = $userModel->getDb()->query($sql);
        $users = $stmt->fetchAll();

        return $this->render('admin/users/index', [
            'title' => 'إدارة المستخدمين',
            'users' => $users
        ], 'admin');
    }

    public function create() {
        if (!Auth::can('manage_users')) {
            Session::flash('error', 'ليس لديك صلاحية لإضافة مستخدمين');
            return $this->response->redirect('/admin/users');
        }

        $roleModel = new Role();
        $roles = $roleModel->all();

        return $this->render('admin/users/create', [
            'title' => 'إضافة مستخدم جديد',
            'roles' => $roles
        ], 'admin');
    }

    public function store() {
        $request = new Request();
        $data = $request->getBody();

        if (!Session::validateCsrf($data['csrf_token'] ?? '')) {
            Session::flash('error', 'خطأ في التحقق');
            return $this->response->redirect('/admin/users/create');
        }

        $userModel = new User();
        $roleModel = new Role();
        $role = $roleModel->find($data['role_id']);

        $userData = [
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => password_hash($data['password'], PASSWORD_DEFAULT),
            'role' => $role['name'], // Backward compatibility
            'role_id' => $data['role_id']
        ];

        if ($userModel->create($userData)) {
            Session::flash('success', 'تم إضافة المستخدم بنجاح');
            return $this->response->redirect('/admin/users');
        }

        Session::flash('error', 'حدث خطأ');
        return $this->response->redirect('/admin/users/create');
    }

    public function edit($id) {
        $userModel = new User();
        $user = $userModel->find($id);
        
        $roleModel = new Role();
        $roles = $roleModel->all();

        return $this->render('admin/users/edit', [
            'title' => 'تعديل مستخدم',
            'user' => $user,
            'roles' => $roles
        ], 'admin');
    }

    public function update($id) {
        $request = new Request();
        $data = $request->getBody();

        if (!Session::validateCsrf($data['csrf_token'] ?? '')) {
            Session::flash('error', 'خطأ في التحقق');
            return $this->response->redirect("/admin/users/edit/$id");
        }

        $userModel = new User();
        $roleModel = new Role();
        $role = $roleModel->find($data['role_id']);

        $updateData = [
            'name' => $data['name'],
            'email' => $data['email'],
            'role' => $role['name'],
            'role_id' => $data['role_id']
        ];

        if (!empty($data['password'])) {
            $updateData['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        }

        if ($userModel->update($id, $updateData)) {
            Session::flash('success', 'تم التحديث بنجاح');
            return $this->response->redirect('/admin/users');
        }

        return $this->response->redirect("/admin/users/edit/$id");
    }

    public function delete($id) {
        $userModel = new User();
        $user = $userModel->find($id);
        if ($user['email'] === 'admin@admin.com') {
            Session::flash('error', 'لا يمكن حذف المدير الرئيسي');
        } else {
            $userModel->delete($id);
            Session::flash('success', 'تم الحذف بنجاح');
        }
        return $this->response->redirect('/admin/users');
    }
}
