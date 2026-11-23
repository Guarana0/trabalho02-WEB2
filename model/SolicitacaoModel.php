<?php

class SolicitacaoModel extends Model
{
    public function criar(int $usuarioId, int $pacoteId, int $quantidade, string $dataInicio, string $dataFim, string $observacoes): bool
    {
        unset($dataFim);

        if ($quantidade < 1) {
            return false;
        }

        $sql = "UPDATE pacotes SET disponivel = disponivel - :quantidade WHERE id = :pacote AND disponivel >= :quantidade";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue('quantidade', $quantidade, PDO::PARAM_INT);
        $stmt->bindValue('pacote', $pacoteId, PDO::PARAM_INT);
        if (!$stmt->execute() || $stmt->rowCount() === 0) {
            return false;
        }

        $sql = "INSERT INTO usuario_pacotes (usuario_id, pacote_id, quantidade, data_reserva, observacoes)
                VALUES (:usuario, :pacote, :quantidade, :data_reserva, :observacoes)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            'usuario' => $usuarioId,
            'pacote' => $pacoteId,
            'quantidade' => $quantidade,
            'data_reserva' => $dataInicio,
            'observacoes' => $observacoes
        ]);
    }

    public function listarPorUsuario(int $usuarioId): array
    {
        $sql = "SELECT s.*, p.nome, p.imagem, p.valor
                FROM usuario_pacotes s
                INNER JOIN pacotes p ON p.id = s.pacote_id
                WHERE s.usuario_id = :usuario
                ORDER BY s.id DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['usuario' => $usuarioId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function cancelar(int $solicitacaoId, int $usuarioId): bool
    {
        $sql = "SELECT pacote_id, quantidade FROM usuario_pacotes
                WHERE id = :id AND usuario_id = :usuario";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $solicitacaoId, 'usuario' => $usuarioId]);
        $solicitacao = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$solicitacao) {
            return false;
        }

        $sql = "DELETE FROM usuario_pacotes WHERE id = :id AND usuario_id = :usuario";
        $stmt = $this->pdo->prepare($sql);
        if (!$stmt->execute(['id' => $solicitacaoId, 'usuario' => $usuarioId]) || $stmt->rowCount() === 0) {
            return false;
        }

        $sql = "UPDATE pacotes SET disponivel = disponivel + :quantidade WHERE id = :pacote";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue('quantidade', (int) $solicitacao['quantidade'], PDO::PARAM_INT);
        $stmt->bindValue('pacote', (int) $solicitacao['pacote_id'], PDO::PARAM_INT);
        return $stmt->execute() && $stmt->rowCount() > 0;
    }
}