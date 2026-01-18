<?php

// Ficheiro: src/Models/Reserva.php

namespace App\Models;

use PDO;
use stdClass;

class Reserva
{
    public $id;
    public $id_cliente;
    public $id_mesa;
    public $data_reserva;
    public $hora_reserva;
    public $status;
    public $observacoes;

    /**
     * Guarda uma nova reserva na base de dados.
     */
    public function save()
    {
        $pdo = Connection::getConnection();

        $stmt = $pdo->prepare(
            "INSERT INTO reservas (id_cliente, id_mesa, data_reserva, hora_reserva, observacoes) 
             VALUES (?, ?, ?, ?, ?)"
        );
        
        $stmt->execute([
            $this->id_cliente,
            $this->id_mesa,
            $this->data_reserva,
            $this->hora_reserva,
            $this->observacoes
        ]);

        // Após guardar a reserva, atualiza o status da mesa para 'reservada'
        if ($stmt->rowCount() > 0) {
            $stmtMesa = $pdo->prepare("UPDATE mesas SET status = 'reservada' WHERE id = ?");
            $stmtMesa->execute([$this->id_mesa]);
        }
    }

    /**
     * Busca todas as reservas de um cliente específico.
     * Usa JOIN para buscar também o número da mesa.
     */
    public static function findByClienteId($idCliente)
    {
        $pdo = Connection::getConnection();
        $stmt = $pdo->prepare(
            "SELECT r.*, m.numero as numero_mesa
             FROM reservas r
             JOIN mesas m ON r.id_mesa = m.id
             WHERE r.id_cliente = ?
             ORDER BY r.data_reserva DESC, r.hora_reserva DESC"
        );
        $stmt->execute([$idCliente]);
        return $stmt->fetchAll(PDO::FETCH_CLASS, stdClass::class);
    }
}