<?php

// Arquivo: src/Controllers/MesaController.php

namespace App\Controllers;

use App\Models\Mesa;

class MesaController
{
    /**
     * Lista todas as mesas.
     */
    public function index()
    {
        $mesas = Mesa::findAll();
        // Carrega a View para listar as mesas (criaremos a seguir)
        require_once __DIR__ . '/../Views/mesas/index.php';
    }

    /**
     * Mostra o formulário para criar uma nova mesa.
     */
    public function create()
    {
        // Carrega a View com o formulário de criação (criaremos a seguir)
        require_once __DIR__ . '/../Views/mesas/create.php';
    }

    /**
     * Salva a nova mesa no banco de dados.
     */
    public function store()
    {
        // Validação para garantir que o número é um número positivo
        if (!is_numeric($_POST['numero']) || $_POST['numero'] <= 0) {
            die("Erro: O número da mesa deve ser um número positivo.");
        }

        $mesa = new Mesa();
        $mesa->numero = $_POST['numero'];
        $mesa->status = $_POST['status']; // 'livre', 'ocupada', 'reservada'
        
        $mesa->save();

        // Redireciona para a lista de mesas
        header('Location: index.php?action=mesa-index');
        exit;
    }

    /**
     * Mostra o formulário para editar uma mesa existente.
     */
    public function edit($id)
    {
        $mesa = Mesa::findById($id);
        // Carrega a View de edição (criaremos a seguir)
        require_once __DIR__ . '/../Views/mesas/edit.php';
    }

    /**
     * Atualiza uma mesa existente no banco.
     */
    public function update($id)
    {
        // Validação para garantir que o número é um número positivo
        if (!is_numeric($_POST['numero']) || $_POST['numero'] <= 0) {
            die("Erro: O número da mesa deve ser um número positivo.");
        }

        $mesa = Mesa::findById($id);
        $mesa->numero = $_POST['numero'];
        $mesa->status = $_POST['status'];

        $mesa->save();
        
        // Redireciona para a lista de mesas
        header('Location: index.php?action=mesa-index');
        exit;
    }

    /**
     * Exclui uma mesa do banco de dados.
     */
    public function delete($id)
    {
        Mesa::delete($id);
        // Redireciona para a lista de mesas
        header('Location: index.php?action=mesa-index');
        exit;
    }
}