<?php

namespace App\Controllers;

use Core\Controller;
use Core\Auth;
use Core\Session;
use Core\Request;
use App\Models\User;

class AuthController extends Controller {

    public function showLogin() {
        if (Auth::check()) {
            return $this->response->redirect('/admin/dashboard');
        }
        
        return $this->render('auth/login', [
            'title' => 'تسجيل الدخول',
            'error' => Session::flash('error'),
            'success' => Session::flash('success')
        ], 'none');
    }

    public function login() {
        $request = new Request();
        $data = $request->getBody();

        if ($request->getMethod() === 'POST') {
            $email = $data['email'] ?? '';
            $password = $data['password'] ?? '';
            $csrfToken = $data['csrf_token'] ?? '';

            // CSRF Validation
            if (!Session::validateCsrf($csrfToken)) {
                Session::flash('error', 'خطأ في التحقق من صحة الطلب (CSRF)');
                return $this->response->redirect('/login');
            }

            if (empty($email) || empty($password)) {
                Session::flash('error', 'الرجاء إدخال البريد الإلكتروني وكلمة المرور');
                return $this->response->redirect('/login');
            }

            $userModel = new User();
            $user = $userModel->findByEmail($email);

            if ($user && password_verify($password, $user['password'])) {
                Auth::login($user);
                Session::flash('success', 'تم تسجيل الدخول بنجاح');
                return $this->response->redirect('/admin/dashboard');
            }

            Session::flash('error', 'بيانات الدخول غير صحيحة');
            return $this->response->redirect('/login');
        }
    }

    public function logout() {
        Auth::logout();
        return $this->response->redirect('/login');
    }
}
