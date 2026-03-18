<?php

namespace App\Controllers\Admin;

use Core\Controller;
use Core\Auth;
use Core\Request;
use Core\Session;
use App\Models\Language;
use App\Models\Translation;

class LanguageController extends Controller {
    public function __construct() {
        parent::__construct();
        if (!Auth::check() || !Auth::can('manage_languages')) {
            Session::flash('error', 'ليس لديك صلاحية لإدارة اللغات');
            $this->response->redirect('/admin/dashboard');
        }
    }

    public function index() {
        $langModel = new Language();
        $languages = $langModel->all();

        return $this->render('admin/languages/index', [
            'title' => 'إدارة اللغات',
            'languages' => $languages
        ], 'admin');
    }

    public function create() {
        return $this->render('admin/languages/create', ['title' => 'إضافة لغة جديدة'], 'admin');
    }

    public function store() {
        $request = new Request();
        $data = $request->getBody();

        if (!Session::validateCsrf($data['csrf_token'] ?? '')) {
            return $this->response->redirect('/admin/languages');
        }

        $langModel = new Language();
        $newLangId = $langModel->create([
            'name' => $data['name'],
            'code' => $data['code'],
            'direction' => $data['direction'],
            'status' => $data['status'] ?? 1
        ]);

        if ($newLangId) {
            // AUTO-SYNC KEYS: Copy all unique keys from translations table to the new language
            $db = $langModel->getDb();
            $syncSql = "INSERT IGNORE INTO translations (lang_id, `key`, `value`) 
                        SELECT ?, `key`, `key` FROM (SELECT DISTINCT `key` FROM translations) as keys_pool";
            $stmt = $db->prepare($syncSql);
            $stmt->execute([$newLangId]);

            Session::flash('success', 'تم إضافة اللغة بنجاح ومزامنة كافة نصوص النظام إليها 🚀');
        }

        return $this->response->redirect('/admin/languages');
    }

    public function translations($id) {
        $langModel = new Language();
        $language = $langModel->find($id);
        if (!$language) return $this->response->redirect('/admin/languages');

        $transModel = new Translation();
        $translations = $transModel->getByLanguage($id);

        return $this->render('admin/languages/translations', [
            'title' => 'ترجمة: ' . $language['name'],
            'language' => $language,
            'translations' => $translations
        ], 'admin');
    }

    public function updateTranslations($id) {
        $request = new Request();
        $data = $request->getBody();

        if (!Session::validateCsrf($data['csrf_token'] ?? '')) {
            return $this->response->redirect('/admin/languages/translations/' . $id);
        }

        $transModel = new Translation();
        foreach ($data['values'] as $key => $value) {
            $transModel->saveTranslation($id, $key, $value);
        }

        Session::flash('success', 'تم تحديث الترجمات بنجاح');
        return $this->response->redirect('/admin/languages/translations/' . $id);
    }

    public function edit($id) {
        $langModel = new Language();
        $language = $langModel->find($id);
        if (!$language) return $this->response->redirect('/admin/languages');

        return $this->render('admin/languages/edit', [
            'title' => 'تعديل اللغة: ' . $language['name'],
            'language' => $language
        ], 'admin');
    }

    public function update($id) {
        $request = new Request();
        $data = $request->getBody();

        if (!Session::validateCsrf($data['csrf_token'] ?? '')) {
            return $this->response->redirect('/admin/languages/edit/' . $id);
        }

        $langModel = new Language();
        
        // If setting as default, unset others first
        if (isset($data['is_default']) && $data['is_default'] == 1) {
            $langModel->getDb()->exec("UPDATE languages SET is_default = 0");
        }

        $langModel->update($id, [
            'name' => $data['name'],
            'direction' => $data['direction'],
            'status' => $data['status'] ?? 1,
            'is_default' => $data['is_default'] ?? 0
        ]);

        Session::flash('success', 'تم تحديث بيانات اللغة بنجاح');
        return $this->response->redirect('/admin/languages');
    }

    public function addKey($id) {
        $request = new Request();
        $data = $request->getBody();

        if (!Session::validateCsrf($data['csrf_token'] ?? '') || empty($data['key'])) {
            return $this->response->redirect('/admin/languages/translations/' . $id);
        }

        $transModel = new Translation();
        $key = trim($data['key']);
        $value = $data['value'] ?? $key;

        // Add key to ALL languages to keep them in sync
        $langModel = new Language();
        $allLangs = $langModel->all();
        
        foreach ($allLangs as $lang) {
            $transModel->saveTranslation($lang['id'], $key, ($lang['id'] == $id ? $value : $key));
        }

        Session::flash('success', 'تم إضافة مفتاح الترجمة الجديد لكافة اللغات');
        return $this->response->redirect('/admin/languages/translations/' . $id);
    }

    public function delete($id) {
        $langModel = new Language();
        $lang = $langModel->find($id);
        if ($lang && $lang['code'] !== 'ar') { // Prevent deleting primary lang
            $langModel->delete($id);
            Session::flash('success', 'تم حذف اللغة');
        }
        return $this->response->redirect('/admin/languages');
    }
}
