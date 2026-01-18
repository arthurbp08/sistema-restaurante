<?php

// Ficheiro: src/Controllers/SiteController.php

namespace App\Controllers;

use App\Models\Cardapio;

class SiteController
{
    /**
     * Mostra a página inicial pública.
     */
    public function index()
    {
        require_once __DIR__ . '/../Views/site/index.php';
    }

    /**
     * Mostra a página PÚBLICA do cardápio para os clientes.
     */
    public function cardapio()
    {
        // Busca todos os itens do cardápio
        $todosOsItens = Cardapio::findAll();

        // Cria um array para agrupar os itens por categoria
        $itensPorCategoria = [];
        foreach ($todosOsItens as $item) {
            // Se um item não tiver categoria, colocamo-lo em 'Outros'
            $categoria = !empty($item->categoria) ? $item->categoria : 'Outros';
            $itensPorCategoria[$categoria][] = $item;
        }
        
        // Carrega a View, que agora terá acesso ao array agrupado
        require_once __DIR__ . '/../Views/site/cardapio.php';
    }
}
