<?php
namespace App\Models;

use Core\Database;
use PDO;

class User {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    // Trouver tous les utilisateurs
    public function findAll() {
        $stmt = $this->db->query('SELECT * FROM users ORDER BY created_at DESC');
        return $stmt->fetchAll();
    }
    // Trouver un utilisateur par son ID
    public function findById($id) {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    // Trouver un utilisateur par son email
    public function findByEmail($email) {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE email = ?');
        $stmt->execute([$email]);
        return $stmt->fetch();
    }

    // Trouver un utilisateur par son token
    public function findByToken($token) {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE token = ?');
        $stmt->execute([$token]);
        return $stmt->fetch();
    }
    // Créer un nouvel utilisateur
    public function create($username, $email, $password, $role = 'visiteur') {
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $token = bin2hex(random_bytes(32));
        $stmt = $this->db->prepare('
            INSERT INTO users (username, email, password, role, token, is_active, created_at)
            VALUES (?, ?, ?, ?, ?, 0, NOW())
        ');
        return $stmt->execute([$username, $email, $hash, $role, $token]);
    }

    // Modifier un utilisateur (admin)
    public function update($id, $username, $email, $role) {
        $stmt = $this->db->prepare('
            UPDATE users SET username = ?, email = ?, role = ? WHERE id = ?
        ');
        return $stmt->execute([$username, $email, $role, $id]);
    }

    // Mettre à jour le token (le mot de passe oublié)
    public function setResetToken($email, $token) {
        $stmt = $this->db->prepare('
            UPDATE users SET token = ? WHERE email = ?
        ');
        return $stmt->execute([$token, $email]);
    }

    //Réinstaller le mot de passe avec le token
    public function resetPassword($token, $Password) {
        $hash = password_hash($Password, PASSWORD_BCRYPT);
        $stmt = $this->db->prepare('
              UPDATE users SET password = ? WHERE token = ?
        ');
        return $stmt->execute([$hash, $token]);
    }

    // Activer un compte avec le token
    public function activate($token) {
        $stmt = $this->db->prepare('
            UPDATE users SET is_active = 1 WHERE token = ?
        ');
        return $stmt->execute([$token]);
    }
    // Supprimer un utilisateur 
    public function delete($id) {
        $stmt = $this->db->prepare('DELETE FROM users WHERE id = ?');
        return $stmt->execute([$id]);
    }
}