<?php

// Arquivo: src/Models/Usuario.php

namespace App\Models;

use PDO;

class Usuario
{
    public $id;
    public $nome;
    public $email;
    public $senha;

    /**
     * Salva um novo usuário no banco de dados.
     * A senha é automaticamente criptografada (hashed) antes de salvar.
     */
    public function save()
    {
        $pdo = Connection::getConnection();

        // Criptografa a senha. Esta é a parte mais importante para a segurança!
        $senhaHash = password_hash($this->senha, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare(
            "INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)"
        );
        
        // Salva a senha criptografada, e não a senha original
        $stmt->execute([
            $this->nome,
            $this->email,
            $senhaHash 
        ]);
    }


    public static function findByEmail($email)
    {
        $pdo = Connection::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = ?");
        $stmt->execute([$email]);
        $stmt->setFetchMode(PDO::FETCH_CLASS, self::class);
        return $stmt->fetch();
    }
}