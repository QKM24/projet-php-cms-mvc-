<?php
namespace App\Controllers;

use App\Models\User;


class AuthController {

    private $userModel;

    public function __construct() {
        $this->userModel = new User();
    }

    public function register() {
        $error   = null;
        $success = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = htmlspecialchars(trim($_POST['username'] ?? ''));
            $email    = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
            $password = $_POST['password'] ?? '';

            if (!$username || !$email || strlen($password) < 8) {
                $error = 'Tous les champs sont obligatoires (mot de passe min. 8 caractères).';
            } elseif ($this->userModel->findByEmail($email)) {
                $error = 'Cet email est déjà utilisé.';
            } else {
                $this->userModel->create($username, $email, $password);
                $user = $this->userModel->findByEmail($email);
                $link = BASE_URL . '/activate?token=' . $user['token'];
                $success = 'Compte créé ! <a href="' . $link . '">Cliquez ici pour activer votre compte</a>';
            }
        }

        require_once dirname(__DIR__) . '/views/auth/register.php';
    }

    public function login() {
        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email    = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
            $password = $_POST['password'] ?? '';
            $user     = $this->userModel->findByEmail($email);

            if (!$user) {
                $error = 'Identifiants incorrects.';
            } elseif (!$user['is_active']) {
                $error = 'Votre compte n\'est pas encore activé.';
            } elseif (!password_verify($password, $user['password'])) {
                $error = 'Identifiants incorrects.';
            } else {
                session_regenerate_id(true);
                $_SESSION['user_id']  = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role']     = $user['role'];
                header('Location: ' . BASE_URL . '/admin/users');
                exit;
            }
        }

        require_once dirname(__DIR__) . '/views/auth/login.php';
    }

    public function logout() {
        session_unset();
        session_destroy();
        header('Location: ' . BASE_URL . '/login');
        exit;
    }

    public function forgotPassword() {
        $error   = null;
        $success = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
            $user  = $this->userModel->findByEmail($email);

            if ($user) {
                $token = bin2hex(random_bytes(32));
                $this->userModel->setResetToken($email, $token);
                $link = BASE_URL . '/reset-password?token=' . $token;
                $success = 'Lien : <a href="' . $link . '">' . $link . '</a>';
            } else {
                $success = 'Si cet email existe, un lien vous a été envoyé.';
            }
        }

        require_once dirname(__DIR__) . '/views/auth/forgot-password.php';
    }

    public function resetPassword() {
        $error   = null;
        $success = null;
        $token   = $_GET['token'] ?? '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $password = $_POST['password'] ?? '';
            $token    = $_POST['token']    ?? '';

            if (strlen($password) < 8) {
                $error = 'Le mot de passe doit faire au moins 
                8 caractères,
                1 majuscule, 
                1 minuscule 
                1 chiffre.';
            } elseif (!$this->userModel->findByToken($token)) {
                $error = 'Token invalide ou expiré.';
            } else {
                $this->userModel->resetPassword($token, $password);
                $success = 'Mot de passe modifié ! <a href="/login">Se connecter</a>';
            }
        }

        require_once dirname(__DIR__) . '/views/auth/forgot-password.php';
    }

    public function activate() {
        $error   = null;
        $success = null;
        $token   = $_GET['token'] ?? '';

        if ($token && $this->userModel->findByToken($token)) {
            $this->userModel->activate($token);
            $success = 'Compte activé ! <a href="/login">Se connecter</a>';
        } else {
            $error = 'Lien invalide ou déjà utilisé.';
        }

        require_once dirname(__DIR__) . '/views/auth/login.php';
    }
}
