<?php

namespace App\Models;

use App\Core\BaseModel;

class PostModel extends BaseModel
{
    protected $table = 'Articles';

    public function findAllByUser(int $userId) {
        $sql = "SELECT * FROM {$this->table} WHERE utilisateur_id = :uid ORDER BY date_creation DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['uid' => $userId]);
        return $stmt->fetchAll();
    }
}