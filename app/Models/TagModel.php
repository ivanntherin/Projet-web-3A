<?php
namespace App\Models;

use App\Core\BaseModel;

class TagModel extends BaseModel {

    public function findAll() {
        return $this->db->query("SELECT * FROM Tags ORDER BY nom_tag ASC")->fetchAll();
    }


    public function create(array $data) {
        // On récupère les valeurs depuis le tableau
        $nom = $data['nom'];
        $slug = $data['slug'];

        $sql = "INSERT INTO Tags (nom_tag, slug) VALUES (:nom, :slug)";
        $stmt = $this->db->prepare($sql);
        
        return $stmt->execute(['nom' => $nom, 'slug' => $slug]);
    }

    public function delete(int $id) {
        $stmt = $this->db->prepare("DELETE FROM Tags WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    public function getTagsByPostId(int $postId) {
        $sql = "SELECT t.* FROM Tags t 
                JOIN Article_Tag at ON t.id = at.tag_id 
                WHERE at.article_id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $postId]);
        return $stmt->fetchAll();
    }

    public function addTagsToPost(int $postId, array $tagIds) {
        $this->db->prepare("DELETE FROM Article_Tag WHERE article_id = ?")->execute([$postId]);

        $sql = "INSERT INTO Article_Tag (article_id, tag_id) VALUES (:article_id, :tag_id)";
        $stmt = $this->db->prepare($sql);

        foreach ($tagIds as $tagId) {
            $stmt->execute([
                'article_id' => $postId,
                'tag_id' => $tagId
            ]);
        }
    }
}