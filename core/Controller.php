<?php

namespace Core;

use App\Models\Setting;

class Controller {
    public $response;
    public $view;

    public function __construct() {
        $this->response = new Response();
        
        // Maintenance Mode Check
        $maintenance = Setting::get('maintenance_mode', '0');
        if ($maintenance == '1' && !Auth::isAdmin()) {
            if (strpos($_SERVER['REQUEST_URI'], '/login') === false) {
                http_response_code(503);
                die("<h1>الموقع في وضع الصيانة</h1><p>نحن نقوم ببعض التحديثات، سنعود قريباً.</p>");
            }
        }
    }

    public function render($view, $data = [], $layout = 'admin') {
        // Global variables for all views
        $data['site_name'] = Setting::get('site_name', 'PHP Core');
        
        return $this->response->render($view, $data, $layout);
    }
}
