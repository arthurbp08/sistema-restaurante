<?php

// Arquivo: src/Models/Cliente.php

namespace App\Models;

use PDO;

class Cliente
{
    public $id;
    public $nome;
    public $email;
    public $senha;
    public $telefone;

    /**
     * alva um novo cliente no banco de dados.
     * A senha é automaticamente criptografada antes de salvar.
     */
    public function save()
    {
        $pdo = Connection::getConnection();

        $senhaHash = password_hash($this->senha, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare(
            "INSERT INTO clientes (nome, email, senha, telefone) VALUES (?, ?, ?, ?)"
        );
        
        $stmt->execute([
            $this->nome,
            $this->email,
            $senhaHash,
            $this->telefone
        ]);
    }

    
    public static function findByEmail($email)
    {
        $pdo = Connection::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM clientes WHERE email = ?");
        $stmt->execute([$email]);
        $stmt->setFetchMode(PDO::FETCH_CLASS, self::class);
        return $stmt->fetch();
    }
}