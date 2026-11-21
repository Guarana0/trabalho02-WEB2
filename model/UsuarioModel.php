<?php

class UsuarioModel extends Model
{
    public function autenticar(string $email, string $senha): array|false
    {
        $sql = "SELECT id, nome, email, senha, ehadmin FROM usuarios WHERE email = :email";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['email' => $email]);
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($usuario && password_verify($senha, $usuario['senha'])) {
            return $usuario;
        }
        return false;
    }

    public function cadastrar(string $nome, string $email, string $senha): bool
    {
        $sql = "INSERT INTO usuarios (nome, email, senha, ehadmin) VALUES (:nome, :email, :senha, 0)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            'nome' => $nome,
            'email' => $email,
            'senha' => password_hash($senha, PASSWORD_DEFAULT)
        ]);
    }

    public function emailExiste(string $email): bool
    {
        $sql = "SELECT id FROM usuarios WHERE email = :email";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['email' => $email]);
        return (bool) $stmt->fetchColumn();
    }
}
