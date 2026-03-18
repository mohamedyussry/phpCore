<?php

namespace App\Controllers\Admin;

use Core\Controller;
use Core\Auth;
use Core\Request;
use Core\Session;
use App\Models\Setting;

class SettingController extends Controller {
    public function __construct() {
        parent::__construct();
        if (!Auth::check() || !Auth::can('manage_settings')) {
            Session::flash('error', 'ليس لديك صلاحية لإدارة الإعدادات');
            $this->response->redirect('/admin/dashboard');
        }
    }

    public function index() {
        $settingModel = new Setting();
        $settings = $settingModel->allGrouped();

        return $this->render('admin/settings/index', [
            'title' => 'الإعدادات العامة',
            'settings' => $settings
        ], 'admin');
    }

    public function update() {
        $request = new Request();
        $data = $request->getBody();

        if (!Session::validateCsrf($data['csrf_token'] ?? '')) {
            Session::flash('error', 'فشل التحقق من الطلب');
            return $this->response->redirect('/admin/settings');
        }

        $settingModel = new Setting();
        
        // Handle only known keys to avoid inserting garbage
        if ($settingModel->updateBulk($data)) {
            Session::flash('success', 'تم تحديث الإعدادات بنجاح 🚀');
        } else {
            Session::flash('error', 'حدث خطأ أثناء حفظ الإعدادات');
        }

        return $this->response->redirect('/admin/settings');
    }
}
