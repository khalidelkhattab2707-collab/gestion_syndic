<?php
require_once 'Model.php';

class Coproprietaire extends Model {
    protected $table = 'coproprietaire';

    public function search($query) {
        $sql = "SELECT id, nom, prenom FROM {$this->table} WHERE nom LIKE :query OR prenom LIKE :query OR numero_appartement LIKE :query";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':query' => "%$query%"]);
        return $stmt->fetchAll();
    }

    public function findByName($name) {
        $sql = "SELECT id FROM {$this->table} WHERE CONCAT(nom, ' ', prenom) LIKE :name LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':name' => "%$name%"]);
        $result = $stmt->fetch();
        return $result ? $result['id'] : null;
    }

    public function getAll() {
        $sql = "SELECT c.*, r.nom as residence_nom FROM {$this->table} c LEFT JOIN residence r ON c.residence_id = r.id ORDER BY c.nom ASC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    public function count() {
        $stmt = $this->db->query("SELECT COUNT(*) as total FROM {$this->table}");
        return $stmt->fetch()['total'] ?? 0;
    }

    public function getById($id) {
        $sql = "SELECT c.*, r.nom as residence_nom FROM {$this->table} c LEFT JOIN residence r ON c.residence_id = r.id WHERE c.id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    public function create($data) {
        $sql = "INSERT INTO {$this->table} (nom, prenom, email, telephone, numero_appartement, superficie, residence_id, type_bien) 
                VALUES (:nom, :prenom, :email, :telephone, :numero_appartement, :superficie, :residence_id, :type_bien)";
        
        try {
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([
                ':nom'                => $data['nom'],
                ':prenom'             => $data['prenom'],
                ':email'              => $data['email'],
                ':telephone'          => $data['telephone'],
                ':numero_appartement' => $data['numero_appartement'],
                ':superficie'         => $data['superficie'],
                ':residence_id'       => $data['residence_id'],
                ':type_bien'          => $data['type_bien'] ?? 'appartement'
            ]);
        } catch (PDOException $e) {
            return false;
        }
    }
}
