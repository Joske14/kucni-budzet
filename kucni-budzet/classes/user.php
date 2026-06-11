<?php
require_once __DIR__ . '/../config/Database.php';

class User extends Database {
    private $db;

    public function __construct() {
        $this->db = $this->getConnection();
    }

    public function register($ime, $email, $lozinka) {
        $hashed = password_hash($lozinka, PASSWORD_BCRYPT);
        $stmt = $this->db->prepare("INSERT INTO korisnici (ime, email, lozinka) VALUES (?, ?, ?)");
        return $stmt->execute([$ime, $email, $hashed]);
    }

    public function login($email, $lozinka) {
        $stmt = $this->db->prepare("SELECT * FROM korisnici WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($lozinka, $user['lozinka'])) {
            session_start();
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_ime'] = $user['ime'];
            return true;
        }
        return false;
    }
}
?>