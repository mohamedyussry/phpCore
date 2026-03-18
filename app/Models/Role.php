<?php

namespace App\Models;

use Core\Model;
use PDO;

class Role extends Model {
    protected $table = 'roles';

    public function getPermissions($roleId) {
        $sql = "SELECT p.* FROM permissions p 
                JOIN role_permission rp ON p.id = rp.permission_id 
                WHERE rp.role_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$roleId]);
        return $stmt->fetchAll();
    }

    public function syncPermissions($roleId, $permissions) {
        // Clear existing
        $stmt = $this->db->prepare("DELETE FROM role_permission WHERE role_id = ?");
        $stmt->execute([$roleId]);

        // Add new
        if (!empty($permissions)) {
            $stmt = $this->db->prepare("INSERT INTO role_permission (role_id, permission_id) VALUES (?, ?)");
            foreach ($permissions as $permissionId) {
                $stmt->execute([$roleId, $permissionId]);
            }
        }
        return true;
    }
}
