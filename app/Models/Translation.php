<?php

namespace App\Models;

use Core\Model;

class Translation extends Model {
    protected $table = 'translations';

    /**
     * Get all translations for a specific language
     */
    public function getByLanguage($langId) {
        $stmt = $this->db->prepare("SELECT `key`, `value` FROM {$this->table} WHERE lang_id = ?");
        $stmt->execute([$langId]);
        return $stmt->fetchAll(\PDO::FETCH_KEY_PAIR);
    }

    /**
     * Upsert a translation
     */
    public function saveTranslation($langId, $key, $value) {
        $stmt = $this->db->prepare("INSERT INTO {$this->table} (lang_id, `key`, `value`) VALUES (?, ?, ?) 
                                     ON DUPLICATE KEY UPDATE `value` = ?");
        return $stmt->execute([$langId, $key, $value, $value]);
    }
}
