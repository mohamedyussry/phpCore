<?php

namespace App\Controllers\Admin;

use Core\Controller;
use Core\Auth;
use Core\Request;
use Core\Session;
use App\Models\Role;
use App\Models\Permission;

class RoleController extends Controller {
    public function __construct() {
        parent::__construct();
        if (!Auth::check() || !Auth::isAdmin()) {
            $this->response->redirect('/login');
        }
    }

    public function index() {
        $roleModel = new Role();
        $roles = $roleModel->all();

        return $this->render('admin/roles/index', [
            'title' => 'إدارة الصلاحيات',
            'roles' => $roles
        ], 'admin');
    }

    public function create() {
        $permModel = new Permission();
        $permissions = $permModel->allByModule();

        return $this->render('admin/roles/create', [
            'title' => 'إضافة دور جديد',
            'permissions' => $permissions
        ], 'admin');
    }

    public function store() {
        $request = new Request();
        $data = $request->getBody();

        if (!Session::validateCsrf($data['csrf_token'] ?? '')) {
            Session::flash('error', 'خطأ في التحقق');
            return $this->response->redirect('/admin/roles/create');
        }

        $roleModel = new Role();
        $roleId = $roleModel->create([
            'name' => $data['name'],
            'display_name' => $data['display_name'],
            'description' => $data['description']
        ]);

        if ($roleId) {
            $roleModel->syncPermissions($roleId, $data['permissions'] ?? []);
            Session::flash('success', 'تم إنشاء الدور بنجاح');
            return $this->response->redirect('/admin/roles');
        }

        Session::flash('error', 'حدث خطأ');
        return $this->response->redirect('/admin/roles/create');
    }

    public function edit($id) {
        $roleModel = new Role();
        $role = $roleModel->find($id);
        
        if (!$role) {
            Session::flash('error', 'الدور غير موجود');
            return $this->response->redirect('/admin/roles');
        }

        $permModel = new Permission();
        $allPermissions = $permModel->allByModule();
        
        $currentPermissions = $roleModel->getPermissions($id);
        $currentPermissionIds = array_column($currentPermissions, 'id');

        return $this->render('admin/roles/edit', [
            'title' => 'تعديل الصلاحيات',
            'role' => $role,
            'allPermissions' => $allPermissions,
            'currentPermissionIds' => $currentPermissionIds
        ], 'admin');
    }

    public function update($id) {
        $request = new Request();
        $data = $request->getBody();

        if (!Session::validateCsrf($data['csrf_token'] ?? '')) {
            Session::flash('error', 'خطأ في التحقق');
            return $this->response->redirect("/admin/roles/edit/$id");
        }

        $roleModel = new Role();
        $roleModel->update($id, [
            'display_name' => $data['display_name'],
            'description' => $data['description']
        ]);

        $roleModel->syncPermissions($id, $data['permissions'] ?? []);

        Session::flash('success', 'تم تحديث الصلاحيات بنجاح');
        return $this->response->redirect('/admin/roles');
    }

    public function delete($id) {
        $roleModel = new Role();
        $role = $roleModel->find($id);
        
        if ($role['name'] === 'admin') {
            Session::flash('error', 'لا يمكن حذف دور مدير النظام');
            return $this->response->redirect('/admin/roles');
        }

        if ($roleModel->delete($id)) {
            Session::flash('success', 'تم حذف الدور بنجاح');
        }
        return $this->response->redirect('/admin/roles');
    }
}
