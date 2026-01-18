<?php

// Ficheiro: src/Controllers/ClienteController.php

namespace App\Controllers;

use App\Models\Cliente;
use App\Models\Reserva;

class ClienteController
{
    // Exibe o formulário de cadastro
    public function create()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Gera o Token CSRF se não existir
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        require_once __DIR__ . '/../Views/clientes/create.php';
    }

    public function store()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // 1. Verificação CSRF
        if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
            die("Erro de segurança: Token CSRF inválido.");
        }

   
        $email = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);
        
        $nome = filter_var($_POST['nome'], FILTER_SANITIZE_FULL_SPECIAL_CHARS); 
        $telefone = filter_var($_POST['telefone'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);

        if (!$email) {
            // Redireciona se o email for inválido
            header('Location: index.php?action=cliente-create&error=email_invalido');
            exit;
        }

        $cliente = new Cliente();
        $cliente->nome = $nome;
        $cliente->email = $email;
        // Mantendo a senha como veio (assumindo que o Model fará o hash)
        $cliente->senha = $_POST['senha']; 
        $cliente->telefone = $telefone;

        $cliente->save();

        header('Location: index.php?action=cliente-login');
        exit;
    }

   
    public function login()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Gera o Token CSRF se não existir
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        require_once __DIR__ . '/../Views/clientes/login.php';
    }

    public function auth()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // 1. Verificação CSRF
        if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
            die("Erro de segurança: Token CSRF inválido.");
        }
        $email = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);

        if (!$email) {
            header('Location: index.php?action=cliente-login&error=email_invalido');
            exit;
        }

        $senha = $_POST['senha'];
        $cliente = Cliente::findByEmail($email);

        if ($cliente && password_verify($senha, $cliente->senha)) {
            $_SESSION['cliente_id'] = $cliente->id;
            $_SESSION['cliente_nome'] = $cliente->nome;

            session_write_close(); 

            header('Location: index.php?action=cliente-dashboard');
            exit;

        } else {
            header('Location: index.php?action=cliente-login&error=1');
            exit;
        }
    }

    public function dashboard()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
   
        if (!isset($_SESSION['cliente_id'])) {
            header('Location: index.php?action=cliente-login');
            exit;
        }

        $reservasDoCliente = Reserva::findByClienteId($_SESSION['cliente_id']);

        require_once __DIR__ . '/../Views/clientes/dashboard.php';
    }

    public function logout()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        session_destroy();
        header('Location: index.php?action=home');
        exit;
    }
}