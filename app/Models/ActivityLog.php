<?php

namespace App\Models;

use Core\Model;

class ActivityLog extends Model {
    protected $table = 'activity_logs';

    /**
     * Log a new activity
     */
    public static function log($action, $description = null, $module = null) {
        $instance = new self();
        $userData = \Core\Session::get('user_id');
        
        return $instance->create([
            'user_id' => $userData,
            'action' => $action,
            'description' => $description,
            'module' => $module,
            'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? null
        ]);
    }

    /**
     * Get all logs with user info
     */
    public function allWithUsers($limit = 100) {
        $sql = "SELECT al.*, u.name as user_name 
                FROM {$this->table} al 
                LEFT JOIN users u ON al.user_id = u.id 
                ORDER BY al.created_at DESC 
                LIMIT $limit";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
}
