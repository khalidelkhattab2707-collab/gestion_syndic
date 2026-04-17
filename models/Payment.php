<?php
require_once 'Model.php';

class Payment extends Model {
    protected $table = 'paiement';

    public function create($data) {
        $sql = "INSERT INTO {$this->table} (coproprietaire_id, montant, date_paiement, mode_reglement, mois, annee) 
                VALUES (:coproprietaire_id, :montant, :date_paiement, :mode_reglement, :mois, :annee)";
        
        try {
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([
                ':coproprietaire_id' => $data['coproprietaire_id'],
                ':montant'           => $data['montant'],
                ':date_paiement'     => $data['date_paiement'],
                ':mode_reglement'    => $data['mode_reglement'],
                ':mois'               => $data['mois'],
                ':annee'              => $data['annee']
            ]);
        } catch (PDOException $e) {
            // Log error or handle it
            return false;
        }
    }

    public function getAll() {
        $sql = "SELECT p.*, CONCAT(c.nom, ' ', c.prenom) as copro_nom, c.nom as nom, c.prenom as prenom
                FROM {$this->table} p 
                JOIN coproprietaire c ON p.coproprietaire_id = c.id 
                ORDER BY p.id DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    public function count() {
        $stmt = $this->db->query("SELECT COUNT(*) as total FROM {$this->table}");
        return $stmt->fetch()['total'] ?? 0;
    }

    public function totalAmount() {
        $stmt = $this->db->query("SELECT SUM(montant) as total FROM {$this->table}");
        return $stmt->fetch()['total'] ?? 0;
    }

    public function getRecent($limit = 5) {
        $sql = "SELECT p.*, CONCAT(c.nom, ' ', c.prenom) as copro_nom
                FROM {$this->table} p 
                JOIN coproprietaire c ON p.coproprietaire_id = c.id 
                ORDER BY p.id DESC LIMIT :limit";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}
