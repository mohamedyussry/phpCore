<?php

namespace App\Models;

use Core\Model;

class Setting extends Model {
    protected $table = 'settings';

    /**
     * Get all settings grouped by their category
     */
    public function allGrouped() {
        $sql = "SELECT * FROM {$this->table} ORDER BY `group` ASC";
        $stmt = $this->db->query($sql);
        $settings = $stmt->fetchAll();
        
        $grouped = [];
        foreach ($settings as $s) {
            $grouped[$s['group']][] = $s;
        }
        return $grouped;
    }

    /**
     * Get a specific setting value by its key
     */
    public static function get($key, $default = null) {
        $instance = new self();
        $sql = "SELECT value FROM {$instance->table} WHERE `key` = ? LIMIT 1";
        $stmt = $instance->db->prepare($sql);
        $stmt->execute([$key]);
        $row = $stmt->fetch();
        return $row ? $row['value'] : $default;
    }

    /**
     * Update settings by key-value array
     */
    public function updateBulk($data) {
        $stmt = $this->db->prepare("UPDATE {$this->table} SET `value` = ? WHERE `key` = ?");
        foreach ($data as $key => $value) {
            // Skip hidden tokens and other specific data
            if (in_array($key, ['csrf_token', '_method'])) continue;
            $stmt->execute([$value, $key]);
        }
        return true;
    }
}
