<?php

namespace Core;

class Response {
    public function setStatusCode(int $code) {
        http_response_code($code);
    }

    public function json($data, $status = 200) {
        header('Content-Type: application/json');
        $this->setStatusCode($status);
        echo json_encode($data);
        exit;
    }

    public function redirect($url) {
        if (strpos($url, '/') === 0) {
            $url = BASE_URL . $url;
        }
        header("Location: $url");
        exit;
    }

    public function render($view, $params = [], $layout = 'main') {
        foreach ($params as $key => $value) {
            $$key = $value;
        }
        
        // Simple View lookup
        $viewFile = __DIR__ . "/../app/Views/$view.php";
        if (file_exists($viewFile)) {
            if ($layout === 'none') {
                include_once $viewFile;
            } else {
                // Auto-detect admin layout if view path starts with admin/
                if ($layout === 'main' && strpos($view, 'admin/') === 0) {
                    $layout = 'admin';
                }

                $prefix = '';
                if ($layout === 'landing') $prefix = 'landing_';
                if ($layout === 'admin') $prefix = 'admin_';
                
                $h = __DIR__ . "/../app/Views/layouts/{$prefix}header.php";
                $f = __DIR__ . "/../app/Views/layouts/{$prefix}footer.php";
                
                include_once (file_exists($h)) ? $h : __DIR__ . "/../app/Views/layouts/header.php";
                include_once $viewFile;
                include_once (file_exists($f)) ? $f : __DIR__ . "/../app/Views/layouts/footer.php";
            }
        } else {
            echo "View $view not found";
        }
    }
}
