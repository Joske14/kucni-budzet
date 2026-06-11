<?php
class Database {
    protected $conn;

    public function getConnection() {
        try {
            $this->conn = new PDO("mysql:host=localhost;dbname=kucni_budzet;charset=utf8mb4", "root", "");
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $this->conn;
        } catch(PDOException $e) {
            die("Greška sa bazom: " . $e->getMessage());
        }
    }
}
?>