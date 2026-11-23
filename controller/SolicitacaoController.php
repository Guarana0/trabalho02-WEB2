<?php

class SolicitacaoController extends Controller
{
    public function criar()
    {
        $this->exigirPerfil('cliente');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->paginaNaoEncontrada();
        }

        $usuarioId = (int) ($_SESSION['usuario_id'] ?? 0);
        $pacoteId = filter_input(INPUT_POST, 'pacote_id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $quantidade = filter_input(INPUT_POST, 'quantidade', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $dataInicioRaw = trim((string) ($_POST['data_inicio'] ?? ''));
        $dataFimRaw = trim((string) ($_POST['data_fim'] ?? ''));
        $observacoes = mb_substr(trim((string) ($_POST['observacoes'] ?? '')), 0, 1000);

        $dataInicio = DateTimeImmutable::createFromFormat('Y-m-d', $dataInicioRaw);
        $dataFim = DateTimeImmutable::createFromFormat('Y-m-d', $dataFimRaw);

        $datasValidas = $dataInicio
            && $dataInicio->format('Y-m-d') === $dataInicioRaw
            && $dataFim
            && $dataFim->format('Y-m-d') === $dataFimRaw
            && $dataFim >= $dataInicio;

        if ($usuarioId <= 0 || !$pacoteId || !$quantidade || !$datasValidas) {
            $this->mensagem('Não foi possível criar a solicitação. Confira os dados e as datas.');
            $this->redirecionar($pacoteId ? 'detalhes&id=' . $pacoteId : 'minhas_solicitacoes');
        }

        $pacote = $this->model('PacoteModel')->listarUm($pacoteId);
        if (!$pacote) {
            $this->mensagem('Pacote não encontrado.');
            $this->redirecionar('minhas_solicitacoes');
        }

        if ($quantidade > (int) $pacote->getQtdDisponivel()) {
            $this->mensagem('Quantidade maior que a disponibilidade do pacote.');
            $this->redirecionar('detalhes&id=' . $pacoteId);
        }

        $model = $this->model('SolicitacaoModel');
        if ($model->criar($usuarioId, $pacoteId, $quantidade, $dataInicioRaw, $dataFimRaw, $observacoes)) {
            $this->mensagem('Solicitação criada com sucesso.');
        } else {
            $this->mensagem('Não foi possível criar a solicitação.');
        }

        $this->redirecionar('minhas_solicitacoes');
    }

    public function listar()
    {
        $this->exigirPerfil('cliente');
        $usuarioId = (int) ($_SESSION['usuario_id'] ?? 0);
        $solicitacoes = $this->model('SolicitacaoModel')->listarPorUsuario($usuarioId);
        $this->render('solicitacoes', ['solicitacoes' => $solicitacoes]);
    }

    public function cancelar()
    {
        $this->exigirPerfil('cliente');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->paginaNaoEncontrada();
        }

        $usuarioId = (int) ($_SESSION['usuario_id'] ?? 0);
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

        if ($usuarioId <= 0 || !$id) {
            $this->mensagem('Solicitação inválida.');
            $this->redirecionar('minhas_solicitacoes');
        }

        if ($this->model('SolicitacaoModel')->cancelar($id, $usuarioId)) {
            $this->mensagem('Solicitação cancelada com sucesso.');
        } else {
            $this->mensagem('Não foi possível cancelar a solicitação.');
        }

        $this->redirecionar('minhas_solicitacoes');
    }
}