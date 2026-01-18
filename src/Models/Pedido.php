<?php

// Arquivo: src/Models/Pedido.php

namespace App\Models;

use PDO;

class Pedido
{
    public $id;
    public $id_mesa;
    public $data_hora;
    public $status; // 'aberto', 'finalizado', 'pago'
    public $valor_total;

    /**
     * Cria um novo pedido para uma mesa ou atualiza um existente.
     */
    public function save()
    {
        $pdo = Connection::getConnection();

        if ($this->id) {
            // Atualiza um pedido existente (ex: mudar o status)
            $stmt = $pdo->prepare(
                "UPDATE pedidos SET id_mesa = ?, status = ?, valor_total = ? WHERE id = ?"
            );
            $stmt->execute([$this->id_mesa, $this->status, $this->valor_total, $this->id]);
        } else {
            // Cria um novo pedido
            $stmt = $pdo->prepare(
                "INSERT INTO pedidos (id_mesa, status) VALUES (?, ?)"
            );
            $stmt->execute([$this->id_mesa, 'aberto']);
            $this->id = $pdo->lastInsertId();
        }
    }

    /**
     * Busca um pedido específico pelo seu ID.
     */
    public static function findById($id)
    {
        $pdo = Connection::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM pedidos WHERE id = ?");
        $stmt->execute([$id]);
        $stmt->setFetchMode(PDO::FETCH_CLASS, self::class);
        return $stmt->fetch();
    }

    /**
     * Função crucial: Encontra o pedido em 'aberto' para uma determinada mesa.
     * Se não existir, retorna false.
     */
    public static function findOpenOrderByMesaId($id_mesa)
    {
        $pdo = Connection::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM pedidos WHERE id_mesa = ? AND status = 'aberto'");
        $stmt->execute([$id_mesa]);
        $stmt->setFetchMode(PDO::FETCH_CLASS, self::class);
        return $stmt->fetch();
    }

    /**
     * Recalcula e atualiza o valor_total de um pedido com base nos seus itens.
     */
    public static function updateTotalValue($id_pedido)
    {
        $pdo = Connection::getConnection();
        
        // Query que soma o preço * quantidade de todos os itens de um pedido
        $stmt = $pdo->prepare(
            "UPDATE pedidos p SET p.valor_total = 
                (SELECT SUM(ip.quantidade * ip.preco_unitario) 
                 FROM itens_pedido ip 
                 WHERE ip.id_pedido = ?)
            WHERE p.id = ?"
        );
        
        return $stmt->execute([$id_pedido, $id_pedido]);
    }
}