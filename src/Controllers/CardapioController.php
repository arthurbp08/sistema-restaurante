<?php

// Arquivo: src/Controllers/CardapioController.php

namespace App\Controllers;


use App\Models\Cardapio;

class CardapioController
{
 
    public function index()
    {
        $itens = Cardapio::findAll();
        require_once __DIR__ . '/../Views/cardapio/index.php';
    }

    

    public function create()
    {
        require_once __DIR__ . '/../Views/cardapio/create.php';
    }

   
    public function store()
    {
        $item = new Cardapio();
        $item->nome = $_POST['nome'];
        $item->descricao = $_POST['descricao'];
        $item->preco = str_replace(',', '.', $_POST['preco']);
        $item->categoria = $_POST['categoria'];
        
        $item->save();

  
        header('Location: index.php?action=cardapio-index');
        exit;
    }

 
    public function edit($id)
    {
        $item = Cardapio::findById($id);
        require_once __DIR__ . '/../Views/cardapio/edit.php';
    }


    public function update($id)
    {
        $item = Cardapio::findById($id);
        
        $item->nome = $_POST['nome'];
        $item->descricao = $_POST['descricao'];
        $item->preco = str_replace(',', '.', $_POST['preco']);
        $item->categoria = $_POST['categoria'];

        $item->save();
  
        header('Location: index.php?action=cardapio-index');
        exit;
    }

  
    public function delete($id)
    {
        Cardapio::delete($id);

        
        header('Location: index.php?action=cardapio-index');
        exit;
    }
}