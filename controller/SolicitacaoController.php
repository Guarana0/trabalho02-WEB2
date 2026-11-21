<?php

class SolicitacaoController extends Controller
{
    public function criar()
    {
        $this->exigirPerfil('cliente');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->paginaNaoEncontrada();
        }

        $pacoteId = filter_input(INPUT_POST, 'pacote_id', FILTER_VALIDATE_INT);
        $quantidade = filter_input(INPUT_POST, 'quantidade', FILTER_VALIDATE_INT);
        $dataInicio = trim($_POST['data_inicio'] ?? '');
        $dataFim = trim($_POST['data_fim'] ?? '');
        $observacoes = trim($_POST['observacoes'] ?? '');

        $pacote = $this->model('PacoteModel')->listarUm((int) $pacoteId);
        if (!$pacote || !$quantidade || $quantidade < 1 || $dataInicio === '' || $dataFim === '' || $dataFim < $dataInicio) {
            $this->mensagem('Não foi possível criar a solicitação. Confira os dados e as datas.');
            $this->redirecionar('detalhes&id=' . (int) $pacoteId);
        }

        if ($quantidade > $pacote->getQtdDisponivel()) {
            $this->mensagem('Quantidade maior que a disponibilidade do pacote.');
            $this->redirecionar('detalhes&id=' . (int) $pacoteId);
        }

        $model = $this->model('SolicitacaoModel');
        if ($model->criar((int) $_SESSION['usuario_id'], (int) $pacoteId, (int) $quantidade, $dataInicio, $dataFim, $observacoes)) {
            $this->mensagem('Solicitação criada com sucesso.');
        } else {
            $this->mensagem('Não foi possível criar a solicitação.');
        }
        $this->redirecionar('minhas_solicitacoes');
    }

    public function listar()
    {
        $this->exigirPerfil('cliente');
        $solicitacoes = $this->model('SolicitacaoModel')->listarPorUsuario((int) $_SESSION['usuario_id']);
        $this->render('solicitacoes', ['solicitacoes' => $solicitacoes]);
    }

    public function cancelar()
    {
        $this->exigirPerfil('cliente');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->paginaNaoEncontrada();
        }

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        if ($this->model('SolicitacaoModel')->cancelar((int) $id, (int) $_SESSION['usuario_id'])) {
            $this->mensagem('Solicitação cancelada com sucesso.');
        } else {
            $this->mensagem('Não foi possível cancelar a solicitação.');
        }
        $this->redirecionar('minhas_solicitacoes');
    }
}
