<?php
namespace App\Models;

use App\Core\BaseModel;

class UserModel extends BaseModel {

    public function findByEmailOrUsername(string $input) {
        $sql = "SELECT * FROM Utilisateurs WHERE email = :input OR nom_utilisateur = :input";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['input' => $input]);
        return $stmt->fetch();
    }

    public function getPermissions(int $userId): array
    { 
        $sql = "SELECT p.nom_permission 
                FROM Permissions p
                JOIN Role_Permission rp ON p.id = rp.permission_id
                JOIN Role_User ru ON rp.role_id = ru.role_id
                WHERE ru.user_id = :id";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $userId]);
        return $stmt->fetchAll(\PDO::FETCH_COLUMN);
    }
    
    public function create(array $data): bool {
    try {
        $this->db->beginTransaction();

        $sqlUser = "INSERT INTO Utilisateurs (nom_utilisateur, email, mot_de_passe) VALUES (:nom, :email, :mdp)";
        $stmtUser = $this->db->prepare($sqlUser);
        $stmtUser->execute([
            'nom' => $data['nom_utilisateur'],
            'email' => $data['email'],
            'mdp' => $data['mot_de_passe']
        ]);
        $userId = $this->db->lastInsertId();

        $stmtRoleSearch = $this->db->prepare("SELECT id FROM Roles WHERE nom_role = 'Contributeur' LIMIT 1");
        $stmtRoleSearch->execute();
        $roleRow = $stmtRoleSearch->fetch();
        
        $roleId = $roleRow ? $roleRow->id : 3; 

        $sqlRole = "INSERT INTO Role_User (user_id, role_id) VALUES (:uid, :rid)";
        $stmtRole = $this->db->prepare($sqlRole);
        $stmtRole->execute([
            'uid' => $userId,
            'rid' => $roleId
        ]);

        $this->db->commit();
        return true;

    } catch (\Exception $e) {
        $this->db->rollBack();
        return false;
    }
}

    public function findAll() {
        $sql = "SELECT u.*, r.nom_role 
                FROM Utilisateurs u
                LEFT JOIN Role_User ru ON u.id = ru.user_id
                LEFT JOIN Roles r ON ru.role_id = r.id
                ORDER BY u.date_inscription DESC";
        return $this->db->query($sql)->fetchAll();
    }
    
    public function delete(int $id) {
        $sql = "DELETE FROM Utilisateurs WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }
}