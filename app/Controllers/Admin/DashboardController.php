<?php

namespace App\Controllers\Admin;

use Core\Controller;
use Core\Auth;

class DashboardController extends Controller {
    public function index() {
        if (!Auth::check() || !Auth::isAdmin()) {
            return $this->response->redirect('/login');
        }

        $user = Auth::user();

        return $this->render('admin/dashboard', [
            'title' => 'لوحة التحكم | الرئيسية',
            'user' => $user
        ], 'admin');
    }
}
