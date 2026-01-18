<?php

// Arquivo: src/Models/Feedback.php

namespace App\Models;

use PDO;

class Feedback
{
    public $id;
    public $nome; // Pode ser nulo para feedbacks anônimos
    public $mensagem;
    public $data_envio;

    /**
     * Salva um novo feedback no banco de dados.
     */
    public function save()
    {
        $pdo = Connection::getConnection();

        $stmt = $pdo->prepare(
            "INSERT INTO feedbacks (nome, mensagem) VALUES (?, ?)"
        );
        
        // Se o campo nome estiver vazio, salva como nulo no banco (anônimo)
        $nomeParaSalvar = empty($this->nome) ? null : $this->nome;

        $stmt->execute([$nomeParaSalvar, $this->mensagem]);
    }

    /**
     * Busca todos os feedbacks, dos mais novos para os mais antigos.
     */
    public static function findAll()
    {
        $pdo = Connection::getConnection();
        $stmt = $pdo->query("SELECT * FROM feedbacks ORDER BY data_envio DESC");
        return $stmt->fetchAll(PDO::FETCH_CLASS, self::class);
    }

    /**
     * Exclui um feedback (função para o administrador).
     */
    public static function delete($id)
    {
        $pdo = Connection::getConnection();
        $stmt = $pdo->prepare("DELETE FROM feedbacks WHERE id = ?");
        return $stmt->execute([$id]);
    }
    /**
     * Conta o total de feedbacks recebidos.
     */
    public static function count()
    {
        $pdo = Connection::getConnection();
        $stmt = $pdo->query("SELECT COUNT(id) FROM feedbacks");
        return $stmt->fetchColumn();
    }
}