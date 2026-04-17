<?php
require_once 'Model.php';

class Residence extends Model {
    protected $table = 'residence';

    public function create($data) {
        $sql = "INSERT INTO {$this->table} (nom, adresse, ville, nombre_unites, annee_construction, description) 
                VALUES (:nom, :adresse, :ville, :nombre_unites, :annee_construction, :description)";
        
        try {
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([
                ':nom'                => $data['nom'],
                ':adresse'            => $data['adresse'],
                ':ville'              => $data['ville'],
                ':nombre_unites'      => $data['nombre_unites'],
                ':annee_construction' => $data['annee_construction'],
                ':description'        => $data['description']
            ]);
        } catch (PDOException $e) {
            return false;
        }
    }

    public function getAll() {
        $stmt = $this->db->query("SELECT * FROM {$this->table} ORDER BY nom ASC");
        return $stmt->fetchAll();
    }

    public function count() {
        $stmt = $this->db->query("SELECT COUNT(*) as total FROM {$this->table}");
        return $stmt->fetch()['total'] ?? 0;
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}
