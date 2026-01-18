<?php

// Ficheiro: src/Controllers/ReservaController.php

namespace App\Controllers;

use App\Models\Mesa;
use App\Models\Reserva;

class ReservaController
{
    /**
     * Mostra o formulário para o cliente criar uma nova reserva.
     */
    public function create()
    {
        // Garante que o cliente está logado
        if (!isset($_SESSION['cliente_id'])) {
            header('Location: index.php?action=cliente-login');
            exit;
        }

        // Busca apenas as mesas que estão 'livres' para mostrar no formulário
        $mesasDisponiveis = Mesa::findAllAvailable();

        // Carrega a view do formulário de reserva
        require_once __DIR__ . '/../Views/reservas/create.php';
    }

    /**
     * Guarda a nova reserva feita pelo cliente.
     */
    public function store()
    {
        // Garante que o cliente está logado
        if (!isset($_SESSION['cliente_id'])) {
            header('Location: index.php?action=cliente-login');
            exit;
        }

        $reserva = new Reserva();
        $reserva->id_cliente = $_SESSION['cliente_id'];
        $reserva->id_mesa = $_POST['id_mesa'];
        $reserva->data_reserva = $_POST['data_reserva'];
        $reserva->hora_reserva = $_POST['hora_reserva'];
        $reserva->observacoes = $_POST['observacoes'];
        
        $reserva->save();

        // Redireciona o cliente de volta para a sua dashboard
        header('Location: index.php?action=cliente-dashboard');
        exit;
    }
}