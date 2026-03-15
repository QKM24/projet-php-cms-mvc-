<?php
namespace App\Controllers;

use App\Models\User;


class UserController {

    private $userModel;

    public function __construct() {
        $this->userModel = new User();
        // Vérifie que l'utilisateur est admin avant toute action
        $this->checkAdmin();
    }


    //Vérifie que l'utilisateur connecté est admin
    private function checkAdmin() {
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
            http_response_code(403);
            die('<h1>403 - Accès refusé</h1><a href="' . BASE_URL . '/login">Retour connexion</a>');
        }
    }

    //Vérifie qu'un utilisateur est connecté (pour éditeur et visiteur)
    public static function checkAuth() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . BASE_URL . '/login');
            exit;
        }
    }

    //Vérifie que l'utilisateur a le rôle éditeur ou admin
    public static function checkEditor() {
        self::checkAuth();
        if (!in_array($_SESSION['role'], ['admin', 'editeur'])) {
            http_response_code(403);
            die('<h1>403 - Accès refusé</h1>');
        }
    }

    // Affiche la liste des utilisateurs
    public function index() {
        $users = $this->userModel->findAll();
        require_once dirname(__DIR__) . '/views/admin/users.php';
    }

    // Modifier un utilisateur
    public function edit() {
        $error   = null;
        $success = null;
        $id      = (int)($_GET['id'] ?? 0);
        $user    = $this->userModel->findById($id);

        if (!$user) {
            die('Utilisateur introuvable.');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = htmlspecialchars(trim($_POST['username'] ?? ''));
            $email    = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
            $role     = $_POST['role'] ?? 'visiteur';

            // Vérifie que le rôle est valide
            if (!in_array($role, ['admin', 'editeur', 'visiteur'])) {
                $role = 'visiteur';
            }

            if (!$username || !$email) {
                $error = 'Tous les champs sont obligatoires.';
            } else {
                $this->userModel->update($id, $username, $email, $role);
                header('Location: ' . BASE_URL . '/admin/users');
                exit;
            }
        }

        require_once dirname(__DIR__) . '/views/admin/users.php';
    }

    // Supprimer un utilisateur
    public function delete() {
        $id = (int)($_GET['id'] ?? 0);

        // Empêche l'admin de se supprimer lui-même
        if ($id === (int)$_SESSION['user_id']) {
            die('Vous ne pouvez pas supprimer votre propre compte.');
        }

        $this->userModel->delete($id);
        header('Location: ' . BASE_URL . '/admin/users');
        exit;
    }
}