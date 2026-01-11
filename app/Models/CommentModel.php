<?php
namespace App\Models;

use App\Core\BaseModel;

class CommentModel extends BaseModel
{
    protected $table = 'Commentaires';

    public function findByPostId(int $articleId)
    {
        $sql = "SELECT * FROM {$this->table} WHERE article_id = ? ORDER BY date_commentaire DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$articleId]);
        return $stmt->fetchAll();
    }

    public function findAllWithPostInfo() {
        $sql = "SELECT c.*, a.titre AS article_titre 
                FROM Commentaires c 
                JOIN Articles a ON c.article_id = a.id 
                ORDER BY c.date_commentaire DESC";
        return $this->db->query($sql)->fetchAll();
    }

    public function approve(int $id) {
        $sql = "UPDATE Commentaires SET statut = 'Approuvé' WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }

    public function delete(int $id) {
        $sql = "DELETE FROM Commentaires WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }
}