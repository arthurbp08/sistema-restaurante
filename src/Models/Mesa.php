<?php

// Ficheiro: src/Models/Mesa.php

namespace App\Models;

use PDO;

class Mesa
{
    // Propriedades da classe (correspondem às colunas da tabela)
    public $id;
    public $numero;
    public $status; // 'livre', 'ocupada', 'reservada'

    /**
     * Busca todas as mesas na base de dados.
     */
    public static function findAll()
    {
        $pdo = Connection::getConnection();
        $stmt = $pdo->query("SELECT * FROM mesas ORDER BY numero ASC");
        // Retorna os resultados como uma lista de objetos da classe Mesa
        return $stmt->fetchAll(PDO::FETCH_CLASS, self::class);
    }

    /**
     * Busca uma mesa específica pelo seu ID.
     */
    public static function findById($id)
    {
        $pdo = Connection::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM mesas WHERE id = ?");
        $stmt->execute([$id]);
        // Define que o resultado deve ser um objeto da classe Mesa
        $stmt->setFetchMode(PDO::FETCH_CLASS, self::class);
        return $stmt->fetch();
    }

    /**
     * Guarda a mesa na base de dados (cria uma nova ou atualiza uma existente).
     */
    public function save()
    {
        $pdo = Connection::getConnection();

        // Se o ID existe, atualiza (UPDATE)
        if ($this->id) {
            $stmt = $pdo->prepare("UPDATE mesas SET numero = ?, status = ? WHERE id = ?");
            $stmt->execute([$this->numero, $this->status, $this->id]);
        }
        // Se não, insere uma nova (INSERT)
        else {
            $stmt = $pdo->prepare("INSERT INTO mesas (numero, status) VALUES (?, ?)");
            $stmt->execute([$this->numero, $this->status]);
            $this->id = $pdo->lastInsertId();
        }
    }

    /**
     * Apaga uma mesa da base de dados pelo ID.
     */
    public static function delete($id)
    {
        $pdo = Connection::getConnection();
        $stmt = $pdo->prepare("DELETE FROM mesas WHERE id = ?");
        return $stmt->execute([$id]);
    }
    
    /**
     * Conta o total de mesas registadas.
     */
    public static function count()
    {
        $pdo = Connection::getConnection();
        $stmt = $pdo->query("SELECT COUNT(id) FROM mesas");
        return $stmt->fetchColumn();
    }

    /**
     * MÉTODO QUE ESTAVA EM FALTA
     * Busca todas as mesas com o status 'livre'.
     */
    public static function findAllAvailable()
    {
        $pdo = Connection::getConnection();
        $stmt = $pdo->query("SELECT * FROM mesas WHERE status = 'livre' ORDER BY numero ASC");
        return $stmt->fetchAll(PDO::FETCH_CLASS, self::class);
    }
}