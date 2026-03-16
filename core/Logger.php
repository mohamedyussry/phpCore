<?php

namespace Core;

class Logger {
    private static $logFile;

    public static function log($message, $level = 'ERROR') {
        if (!self::$logFile) {
            self::$logFile = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'logs' . DIRECTORY_SEPARATOR . 'error.log';
        }

        $logDir = dirname(self::$logFile);
        if (!is_dir($logDir)) {
            mkdir($logDir, 0777, true);
        }

        $date = date('Y-m-d H:i:s');
        $formattedMessage = "[$date] [$level]: $message" . PHP_EOL;

        try {
            file_put_contents(self::$logFile, $formattedMessage, FILE_APPEND);
        } catch (\Exception $e) {
            // Fallback to PHP's built-in error log
            error_log("Failed to write to custom log file: " . self::$logFile);
            error_log($formattedMessage);
        }
    }

    public static function setupErrorHandling() {
        if (!self::$logFile) {
            self::$logFile = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'logs' . DIRECTORY_SEPARATOR . 'error.log';
        }

        // إعداد تسجيل الأخطاء في PHP
        error_reporting(E_ALL);
        ini_set('display_errors', 1); 
        ini_set('log_errors', 1);
        ini_set('error_log', self::$logFile);

        // معالج مخصص للأخطاء
        set_error_handler(function($errno, $errstr, $errfile, $errline) {
            // تجاهل التحذيرات البسيطة إذا لم نكن نريدها، لكن هنا سنسجلها
            $message = "Error [$errno]: $errstr in $errfile on line $errline";
            self::log($message, 'PHP_ERROR');
            return false; // يمرر الخطأ لمعالج PHP الافتراضي أيضاً
        });

        // معالج مخصص للاستثناءات (Exceptions)
        set_exception_handler(function($exception) {
            $message = "Uncaught Exception: " . $exception->getMessage() . " in " . $exception->getFile() . " on line " . $exception->getLine();
            self::log($message, 'EXCEPTION');
            if (php_sapi_name() !== 'cli') {
                http_response_code(500);
                echo "<h1>حدث خطأ فني</h1><p>تم تسجيل الخطأ، يرجى التواصل مع الإدارة.</p>";
            }
        });

        // التقاط الأخطاء القاتلة (Fatal Errors)
        register_shutdown_function(function() {
            $error = error_get_last();
            if ($error !== NULL && in_array($error['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR])) {
                $message = "Fatal Error: " . $error['message'] . " in " . $error['file'] . " on line " . $error['line'];
                self::log($message, 'FATAL');
                if (php_sapi_name() !== 'cli') {
                    http_response_code(500);
                    echo "<h1>خطأ في النظام</h1><p>حدث خطأ غير متوقع، يرجى مراجعة سجل الأخطاء.</p>";
                }
            }
        });
    }
}
