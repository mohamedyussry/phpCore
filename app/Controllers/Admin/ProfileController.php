<?php

namespace App\Controllers\Admin;

use Core\Controller;
use Core\Auth;
use Core\Request;
use Core\Session;
use App\Models\User;

class ProfileController extends Controller {
    public function __construct() {
        parent::__construct();
        if (!Auth::check()) {
            $this->response->redirect('/login');
        }
    }

    public function index() {
        $userModel = new User();
        $user = $userModel->find(Auth::user()['id']);

        return $this->render('admin/profile/index', [
            'title' => 'الملف الشخصي',
            'user' => $user
        ], 'admin');
    }

    public function update() {
        $request = new Request();
        $data = $request->getBody();

        if (!Session::validateCsrf($data['csrf_token'] ?? '')) {
            Session::flash('error', 'فشل التحقق');
            return $this->response->redirect('/admin/profile');
        }

        $userModel = new User();
        $userId = Auth::user()['id'];

        $updateData = [
            'name' => $data['name'],
            'email' => $data['email']
        ];

        // Handle Avatar Upload
        if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
            $file = $_FILES['avatar'];
            $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
            $fileName = 'avatar_' . $userId . '_' . time() . '.' . $ext;
            $uploadPath = dirname(dirname(dirname(__DIR__))) . '/public/uploads/avatars/' . $fileName;

            if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
                $updateData['avatar'] = $fileName;
            }
        }

        if ($userModel->update($userId, $updateData)) {
            // Update Session
            Session::set('user_name', $data['name']);
            Session::set('user_email', $data['email']);
            if (isset($updateData['avatar'])) {
                Session::set('user_avatar', $updateData['avatar']);
            }

            Session::flash('success', 'تم تحديث ملفك الشخصي بنجاح ✨');
        }

        return $this->response->redirect('/admin/profile');
    }

    public function updatePassword() {
        $request = new Request();
        $data = $request->getBody();

        if (!Session::validateCsrf($data['csrf_token'] ?? '')) {
            Session::flash('error', 'فشل التحقق');
            return $this->response->redirect('/admin/profile');
        }

        $userModel = new User();
        $user = $userModel->find(Auth::user()['id']);

        if (!password_verify($data['current_password'], $user['password'])) {
            Session::flash('error', 'كلمة المرور الحالية غير صحيحة');
            return $this->response->redirect('/admin/profile');
        }

        if ($data['new_password'] !== $data['confirm_password']) {
            Session::flash('error', 'كلمتا المرور الجديدتان غير متطابقتين');
            return $this->response->redirect('/admin/profile');
        }

        if ($userModel->update($user['id'], ['password' => password_hash($data['new_password'], PASSWORD_DEFAULT)])) {
            Session::flash('success', 'تم تغيير كلمة المرور بنجاح 🔐');
        }

        return $this->response->redirect('/admin/profile');
    }
}
