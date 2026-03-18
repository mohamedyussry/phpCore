<?php

namespace App\Models;

use Core\Model;

class Language extends Model {
    protected $table = 'languages';

    public function allActive() {
        return $this->where('status', 1);
    }

    public function getByCode($code) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE code = ? LIMIT 1");
        $stmt->execute([$code]);
        return $stmt->fetch();
    }
}
