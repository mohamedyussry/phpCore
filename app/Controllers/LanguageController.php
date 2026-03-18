<?php

namespace App\Controllers;

use Core\Controller;
use Core\Session;

class LanguageController extends Controller {
    public function switch($lang) {
        $available = ['ar', 'en'];
        if (in_array($lang, $available)) {
            $_SESSION['lang'] = $lang;
        }

        // Redirect back
        $referer = $_SERVER['HTTP_REFERER'] ?? BASE_URL . '/admin/dashboard';
        return $this->response->redirect($referer);
    }
}
