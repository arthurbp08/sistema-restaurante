<?php

// Arquivo: src/Models/Cardapio.php

namespace App\Models;

use PDO;

class Cardapio
{
 
    public $id;
    public $nome;
    public $descricao;
    public $preco;
    public $categoria;

    
    public static function findAll()
    {
        $pdo = Connection::getConnection();
        $stmt = $pdo->query("SELECT * FROM cardapio ORDER BY nome ASC");
        // Retorna os resultados como uma lista de objetos da classe Cardapio
        return $stmt->fetchAll(PDO::FETCH_CLASS, self::class);
    }

    /**
     * Busca um item específico pelo seu ID.
     */
    public static function findById($id)
    {
        $pdo = Connection::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM cardapio WHERE id = ?");
        $stmt->execute([$id]);
        // Define que o resultado deve ser um objeto da classe Cardapio
        $stmt->setFetchMode(PDO::FETCH_CLASS, self::class);
        return $stmt->fetch();
    }

    /**
     * Salva o item no banco de dados (cria um novo ou atualiza um existente).
     */
    public function save()
    {
        $pdo = Connection::getConnection();

        // Verifica se o ID já existe. Se sim, é uma atualização (UPDATE).
        if ($this->id) {
            $stmt = $pdo->prepare(
                "UPDATE cardapio SET nome = ?, descricao = ?, preco = ?, categoria = ? WHERE id = ?"
            );
            $stmt->execute([$this->nome, $this->descricao, $this->preco, $this->categoria, $this->id]);
        } 
        // Se não tem ID, é uma inserção (INSERT).
        else {
            $stmt = $pdo->prepare(
                "INSERT INTO cardapio (nome, descricao, preco, categoria) VALUES (?, ?, ?, ?)"
            );
            $stmt->execute([$this->nome, $this->descricao, $this->preco, $this->categoria]);
            // Atribui o ID gerado pelo banco de dados ao objeto
            $this->id = $pdo->lastInsertId();
        }
    }

    /**
     * Exclui um item do banco de dados pelo ID.
     */
    public static function delete($id)
    {
        $pdo = Connection::getConnection();
        $stmt = $pdo->prepare("DELETE FROM cardapio WHERE id = ?");
        return $stmt->execute([$id]);
    }
    /**
     * Conta o total de itens no cardápio.
     */
    public static function count()
    {
        $pdo = Connection::getConnection();
        $stmt = $pdo->query("SELECT COUNT(id) FROM cardapio");
        return $stmt->fetchColumn();
    }
}