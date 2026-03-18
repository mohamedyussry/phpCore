<?php

namespace App\Controllers\Admin;

use Core\Controller;
use Core\Auth;
use Core\Session;
use App\Models\ActivityLog;

class LogController extends Controller {
    public function __construct() {
        parent::__construct();
        if (!Auth::check() || !Auth::isAdmin()) {
            Session::flash('error', 'ليس لديك صلاحية لعرض السجلات');
            $this->response->redirect('/admin/dashboard');
        }
    }

    /**
     * Display combined activity and error logs view
     */
    public function index() {
        $activityLogModel = new ActivityLog();
        $activities = $activityLogModel->allWithUsers(200);

        // Read Error Logs from File
        $errorLogs = $this->getErrorLogs(100);

        return $this->render('admin/logs/index', [
            'title' => 'سجلات النظام',
            'activities' => $activities,
            'errorLogs' => $errorLogs
        ], 'admin');
    }

    /**
     * Clear the error log file
     */
    public function clearErrors() {
        $logFile = dirname(dirname(dirname(__DIR__))) . DIRECTORY_SEPARATOR . 'logs' . DIRECTORY_SEPARATOR . 'error.log';
        if (file_exists($logFile)) {
            file_put_contents($logFile, "");
            Session::flash('success', 'تم مسح سجل الأخطاء بنجاح');
        }
        return $this->response->redirect('/admin/logs');
    }

    private function getErrorLogs($linesNum = 100) {
        $logFile = dirname(dirname(dirname(__DIR__))) . DIRECTORY_SEPARATOR . 'logs' . DIRECTORY_SEPARATOR . 'error.log';
        if (!file_exists($logFile)) return [];

        $lines = file($logFile);
        $totalLines = count($lines);
        $start = max(0, $totalLines - $linesNum);
        
        $lastLines = array_slice($lines, $start);
        return array_reverse($lastLines); // SHOW NEWEST FIRST
    }
}
