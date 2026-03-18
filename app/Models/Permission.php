<?php

namespace App\Models;

use Core\Model;

class Permission extends Model {
    protected $table = 'permissions';

    public function allByModule() {
        $permissions = $this->all();
        $grouped = [];
        foreach ($permissions as $p) {
            $grouped[$p['module']][] = $p;
        }
        return $grouped;
    }
}
