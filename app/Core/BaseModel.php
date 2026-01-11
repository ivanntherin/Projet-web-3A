<?php

namespace App\Core;

use PDO;
use PDOException;
use App\Core\Logger;

class BaseModel
{
    protected $db;
    protected $logger;
    protected $table;

    public function __construct()
    {
        $this->logger = Logger::getInstance();

        $host = 'localhost';
        $dbname = 'blog_db'; 
        $username = 'root';
        $password = '';

        try {
            $this->db = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
            $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_OBJ);
        } catch (PDOException $e) {
            $this->logger->error("Erreur Connexion BDD : " . $e->getMessage());
            die("<h1>Erreur BDD</h1><p>Impossible de se connecter.</p>");
        }
    }

    public function findAll()
    {
        try {
            $table = $this->getTableName();
            $order = "";
            if ($table === 'Articles') {
                $order = "ORDER BY date_creation DESC";
            }
            
            $stmt = $this->db->query("SELECT * FROM $table $order");
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            $this->logger->error("Erreur findAll ($table) : " . $e->getMessage());
            return [];
        }
    }

    public function find($id)
    {
        try {
            $table = $this->getTableName();
            $stmt = $this->db->prepare("SELECT * FROM $table WHERE id = ?");
            $stmt->execute([$id]);
            return $stmt->fetch();
        } catch (PDOException $e) {
            $this->logger->error("Erreur find ($table) : " . $e->getMessage());
            return false;
        }
    }

    protected function getTableName()
    {
        if (isset($this->table)) {
            return $this->table;
        }

        $className = (new \ReflectionClass($this))->getShortName();
        return strtolower(str_replace('Model', '', $className)) . 's';
    }

    public function create(array $data)
    {
        try {
            $table = $this->getTableName();
            
            $columns = implode(', ', array_keys($data));
            
            $placeholders = implode(', ', array_fill(0, count($data), '?'));

            $sql = "INSERT INTO $table ($columns) VALUES ($placeholders)";
            
            $stmt = $this->db->prepare($sql);
            
            $stmt->execute(array_values($data));
            
            return $this->db->lastInsertId();
        } catch (PDOException $e) {
            $this->logger->error("Erreur create ($table) : " . $e->getMessage());
            return false;
        }
    }


    public function delete(int $id)
    {
        try {
            $table = $this->getTableName();
            $stmt = $this->db->prepare("DELETE FROM $table WHERE id = ?");
            return $stmt->execute([$id]);
        } catch (\PDOException $e) {
            if ($this->logger) {
                $this->logger->error("Erreur delete ($table) : " . $e->getMessage());
            }
            return false;
        }
    }


    public function update(int $id, array $data)
    {
        try {
            $table = $this->getTableName();
            
            $setString = "";
            $values = [];
            
            foreach ($data as $key => $value) {
                $setString .= "$key = ?, ";
                $values[] = $value;
            }
            
            $setString = rtrim($setString, ", ");
            
            $values[] = $id;

            $sql = "UPDATE $table SET $setString WHERE id = ?";
            
            $stmt = $this->db->prepare($sql);
            return $stmt->execute($values);
            
        } catch (\PDOException $e) {
            if ($this->logger) $this->logger->error("Erreur update ($table) : " . $e->getMessage());
            return false;
        }
    }
}