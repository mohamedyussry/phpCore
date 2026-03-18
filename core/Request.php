<?php

namespace Core;

class Request {
    public function getPath() {
        $path = $_SERVER['REQUEST_URI'] ?? '/';
        
        // الحصول على مسار المجلد الذي يحتوي على المشروع (مثلاً /dropshipping)
        // سنعتمد على أن المشروع في مجلد فرعي داخل htdocs
        $scriptName = $_SERVER['SCRIPT_NAME'];
        $baseDir = dirname($scriptName);
        if (basename($baseDir) === 'public') {
            $baseDir = dirname($baseDir);
        }
        $baseDir = str_replace('\\', '/', $baseDir);
        $baseDir = rtrim($baseDir, '/');
        
        // إزالة الجزء الخاص بالمجلد الفرعي من بداية الرابط
        if (!empty($baseDir) && strpos($path, $baseDir) === 0) {
            $path = substr($path, strlen($baseDir));
        }

        // إزالة أي مسارات إضافية متعلقة بمجلد public إذا ظهرت
        $path = str_replace('/public', '', $path);

        $position = strpos($path, '?');
        if ($position !== false) {
            $path = substr($path, 0, $position);
        }

        return '/' . ltrim($path, '/');
    }

    public function getMethod() {
        return strtoupper($_SERVER['REQUEST_METHOD']);
    }

    public function getBody() {
        $body = [];
        if ($this->getMethod() === 'GET') {
            foreach ($_GET as $key => $value) {
                $body[$key] = filter_input(INPUT_GET, $key, FILTER_SANITIZE_SPECIAL_CHARS);
            }
        }
        if ($this->getMethod() === 'POST') {
            foreach ($_POST as $key => $value) {
                $body[$key] = filter_input(INPUT_POST, $key, FILTER_SANITIZE_SPECIAL_CHARS);
            }
        }
        return $body;
    }
}
