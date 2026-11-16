<?php
require_once __DIR__ . '/Model.php';

class UsuarioModel extends Model{
    public function autenticar(string $email, string $senha): array|false
    {
        $stmt = $this->pdo->prepare("SELECT id, nome, senha FROM usuarios WHERE email = :email");
        $stmt->execute(['email' => $email]);
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($usuario && password_verify($senha, $usuario['senha'])) {
            return ['id' => $usuario['id'], 'nome' => $usuario['nome']];
        }
        return false;
    }
}
