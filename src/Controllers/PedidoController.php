<?php

// Arquivo: src/Controllers/PedidoController.php

namespace App\Controllers;

use App\Models\Cardapio;
use App\Models\ItemPedido;
use App\Models\Mesa;
use App\Models\Pedido;

class PedidoController
{
    /**
     * Mostra a tela de detalhes de um pedido para uma mesa específica.
     */
    public function show($id_mesa)
    {
        $mesa = Mesa::findById($id_mesa);
        if (!$mesa) {
            die("Erro: Mesa não encontrada.");
        }

        $pedido = Pedido::findOpenOrderByMesaId($id_mesa);

        if (!$pedido) {
            $novoPedido = new Pedido();
            $novoPedido->id_mesa = $id_mesa;
            $novoPedido->save();
            $pedido = Pedido::findById($novoPedido->id);
        }

        $itensDoPedido = ItemPedido::findAllByPedidoId($pedido->id);
        $itensCardapio = Cardapio::findAll();

        require_once __DIR__ . '/../Views/pedidos/show.php';
    }

    /**
     * Adiciona um novo item ao pedido.
     */
    public function addItem()
    {
        $id_pedido = $_POST['id_pedido'];
        $id_mesa = $_POST['id_mesa']; // Pegamos o id_mesa para saber para onde voltar
        
        $item = new ItemPedido();
        $item->id_pedido = $id_pedido;
        $item->id_cardapio = $_POST['id_cardapio'];
        $item->quantidade = $_POST['quantidade'];
        
        $item->save();

        // Redireciona de volta para a tela do pedido daquela mesa
        header("Location: index.php?action=pedido-show&id_mesa=$id_mesa");
        exit;
    }

    /**
     * Remove um item do pedido.
     */
    public function removeItem($id_item)
    {
        $id_mesa = $_GET['id_mesa']; // Pegamos o id_mesa para saber para onde voltar
        ItemPedido::delete($id_item);

        // Redireciona de volta para a tela do pedido daquela mesa
        header("Location: index.php?action=pedido-show&id_mesa=$id_mesa");
        exit;
    }

    /**
     * Finaliza um pedido, mudando seu status.
     */
    public function finish($id_pedido)
    {
        $pedido = Pedido::findById($id_pedido);
        if ($pedido) {
            $pedido->status = 'finalizado';
            $pedido->save();
        }

        // Redireciona para a lista de mesas
        header('Location: index.php?action=mesa-index');
        exit;
    }
}