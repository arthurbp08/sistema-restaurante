<?php

// Arquivo: src/Controllers/UsuarioController.php

namespace App\Controllers;

use App\Models\Usuario;

class UsuarioController
{
    /**
     * Mostra o formulário para criar um novo usuário.
     */
    public function create()
    {
        require_once __DIR__ . '/../Views/usuarios/create.php';
    }

    /**
     * Salva o novo usuário no banco de dados.
     */
    public function store()
    {
        $usuario = new Usuario();
        $usuario->nome = $_POST['nome'];
        $usuario->email = $_POST['email'];
        $usuario->senha = $_POST['senha'];

        $usuario->save();

        // Por enquanto, vamos apenas mostrar uma mensagem de sucesso.
        // Mais tarde, redirecionaremos para a tela de login.
        echo "<h1>Usuário cadastrado com sucesso!</h1>";
        echo "<p>Agora podemos criar a tela de login.</p>";
    }
}