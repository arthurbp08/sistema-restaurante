<?php

// Arquivo: src/Models/ItemPedido.php

namespace App\Models;

use PDO;
use stdClass;

class ItemPedido
{
    public $id;
    public $id_pedido;
    public $id_cardapio;
    public $quantidade;
    public $preco_unitario;

    /**
     * Adiciona um item de cardápio a um pedido existente.
     */
    public function save()
    {
        $pdo = Connection::getConnection();

        // Antes de salvar, busca o preço atual do item no cardápio
        $cardapioItem = Cardapio::findById($this->id_cardapio);
        if ($cardapioItem) {
            $this->preco_unitario = $cardapioItem->preco;

            $stmt = $pdo->prepare(
                "INSERT INTO itens_pedido (id_pedido, id_cardapio, quantidade, preco_unitario) VALUES (?, ?, ?, ?)"
            );
            $stmt->execute([
                $this->id_pedido,
                $this->id_cardapio,
                $this->quantidade,
                $this->preco_unitario
            ]);
            
            // Após inserir, atualiza o valor total do pedido principal
            Pedido::updateTotalValue($this->id_pedido);
        }
    }

    /**
     * Busca todos os itens de um pedido específico.
     * Esta é a query com JOIN: ela junta `itens_pedido` com `cardapio`
     * para podermos mostrar o NOME do produto.
     */
    public static function findAllByPedidoId($id_pedido)
    {
        $pdo = Connection::getConnection();
        $stmt = $pdo->prepare(
            "SELECT ip.*, c.nome as nome_item 
             FROM itens_pedido ip
             JOIN cardapio c ON ip.id_cardapio = c.id
             WHERE ip.id_pedido = ?
             ORDER BY c.nome ASC"
        );
        $stmt->execute([$id_pedido]);
        // Retorna como um array de objetos genéricos
        return $stmt->fetchAll(PDO::FETCH_CLASS, stdClass::class);
    }

    /**
     * Exclui um item de um pedido.
     */
    public static function delete($id_item_pedido)
    {
        $pdo = Connection::getConnection();

        // Antes de deletar, precisamos saber a qual pedido ele pertence para atualizar o total
        $stmt_find = $pdo->prepare("SELECT id_pedido FROM itens_pedido WHERE id = ?");
        $stmt_find->execute([$id_item_pedido]);
        $item = $stmt_find->fetch(PDO::FETCH_OBJ);

        if ($item) {
            $id_pedido = $item->id_pedido;

            $stmt_delete = $pdo->prepare("DELETE FROM itens_pedido WHERE id = ?");
            $deleted = $stmt_delete->execute([$id_item_pedido]);

            if ($deleted) {
                // Após deletar, atualiza o valor total do pedido principal
                Pedido::updateTotalValue($id_pedido);
                return true;
            }
        }
        return false;
    }
}