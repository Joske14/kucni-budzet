<?php
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../interfaces/CrudInterface.php';

class Transakcija extends Database implements CrudInterface {
    private $db;

    public function __construct() {
        $this->db = $this->getConnection();
        if (session_status() == PHP_SESSION_NONE) { session_start(); }
    }

    public function create($data) {
        $stmt = $this->db->prepare("INSERT INTO transakcije (korisnik_id, tip, iznos, opis) VALUES (?, ?, ?, ?)");
        return $stmt->execute([$_SESSION['user_id'], $data['tip'], $data['iznos'], $data['opis']]);
    }

    public function read() {
        $stmt = $this->db->prepare("SELECT * FROM transakcije WHERE korisnik_id = ? ORDER BY id DESC");
        $stmt->execute([$_SESSION['user_id']]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM transakcije WHERE id = ? AND korisnik_id = ?");
        return $stmt->execute([$id, $_SESSION['user_id']]);
    }
}
?>