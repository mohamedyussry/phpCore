<?php

namespace App\Controllers;

use Core\Controller;
use Core\Auth;
use App\Models\User;

class AuthController extends Controller {

    public function showLogin() {
        if (Auth::check()) {
            return $this->response->redirect('/admin/dashboard');
        }
        
        return $this->render('auth/login', [
            'title' => 'تسجيل الدخول'
        ], 'none'); // No default header/footer for the login page
    }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';

            if (empty($email) || empty($password)) {
                return $this->render('auth/login', [
                    'title' => 'تسجيل الدخول',
                    'error' => 'الرجاء إدخال البريد الإلكتروني وكلمة المرور'
                ], 'none');
            }

            $userModel = new User();
            $user = $userModel->findByEmail($email);

            // Using password_verify if hashed, or basic comparison if not.
            // For production, always use password_verify.
            if ($user && password_verify($password, $user['password'])) {
                Auth::login($user);
                return $this->response->redirect('/admin/dashboard');
            }

            return $this->render('auth/login', [
                'title' => 'تسجيل الدخول',
                'error' => 'بيانات الدخول غير صحيحة'
            ], 'none');
        }
    }

    public function logout() {
        Auth::logout();
        return $this->response->redirect('/login');
    }
}
