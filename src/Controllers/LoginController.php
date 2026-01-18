<?php

namespace App\Controllers;

use App\Models\Usuario;

class LoginController
{
    /**
     * Mostra a página de login.
     */
    public function index()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        require_once __DIR__ . '/../Views/login/index.php';
    }

    /**
     * Autentica o usuário.
     */
    public function auth()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
            die("Erro de segurança: Token CSRF inválido.");
        }

        $email = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);

        if (!$email) {
            header('Location: index.php?action=login-index&error=email_invalido');
            exit;
        }

        $senha = $_POST['senha'];
        $usuario = Usuario::findByEmail($email);

        if ($usuario && password_verify($senha, $usuario->senha)) {
            
            $_SESSION['usuario_id'] = $usuario->id;

            if (isset($_POST['lembrar'])) {
                setcookie('lembrar_email', $email, time() + (86400 * 30), "/"); 
            } else {
                setcookie('lembrar_email', '', time() - 3600, "/");
            }

            header('Location: index.php?action=admin-home');
            exit;

        } else {
            header('Location: index.php?action=login-index&error=1');
            exit;
        }
    }
    
    /**
     * Faz o logout do usuário.
     */
    public function logout()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        session_destroy();
        header('Location: index.php?action=login-index');
        exit;
    }
}