<?php

class PacoteController extends Controller
{
    public function inicio()
    {
        $pacotes = $this->model('PacoteModel')->listarTodosOsPacotes();
        $this->render('inicio', ['pacotes' => $pacotes]);
    }

    public function listar()
    {
        $categoria = $_GET['categoria'] ?? 'todos';
        $pacotes = $this->model('PacoteModel')->listarPorCategoria($categoria);
        $this->render('pacotes', ['pacotes' => $pacotes, 'categoria' => $categoria]);
    }

    public function detalhes()
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        $pacote = $this->model('PacoteModel')->listarUm((int) $id);
        if (!$pacote) {
            $this->paginaNaoEncontrada();
        }
        $this->render('detalhes', ['pacote' => $pacote]);
    }

    public function adminListar()
    {
        $this->exigirPerfil('admin');
        $pacotes = $this->model('PacoteModel')->listarTodosOsPacotes();
        $this->render('admin_pacotes', ['pacotes' => $pacotes]);
    }

    public function adminCriar()
    {
        $this->exigirPerfil('admin');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->render('admin_pacote_form', ['pacote' => null]);
            return;
        }

        $pacote = $this->pacoteDoPost();
        if (!$pacote) {
            $this->render('admin_pacote_form', ['pacote' => null, 'erro' => 'Preencha todos os campos.']);
            return;
        }

        $model = $this->model('PacoteModel');
        if ($model->cadastrarPacote($pacote, (int) $_SESSION['usuario_id'])) {
            $this->mensagem('Pacote cadastrado com sucesso.');
            $this->redirecionar('admin_pacotes');
        }
        $this->render('admin_pacote_form', ['pacote' => null, 'erro' => 'Não foi possível cadastrar.']);
    }

    public function adminEditar()
    {
        $this->exigirPerfil('admin');
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        $model = $this->model('PacoteModel');
        $pacote = $model->listarUm((int) $id);

        if (!$pacote) {
            $this->paginaNaoEncontrada();
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->render('admin_pacote_form', ['pacote' => $pacote]);
            return;
        }

        $novoPacote = $this->pacoteDoPost((int) $id);
        if (!$novoPacote) {
            $this->render('admin_pacote_form', ['pacote' => $pacote, 'erro' => 'Preencha todos os campos.']);
            return;
        }

        if ($model->editarPacote((int) $id, $novoPacote, (int) $_SESSION['usuario_id'])) {
            $this->mensagem('Pacote alterado com sucesso.');
            $this->redirecionar('admin_pacotes');
        }
        $this->render('admin_pacote_form', ['pacote' => $pacote, 'erro' => 'Não foi possível alterar.']);
    }

    public function adminExcluir()
    {
        $this->exigirPerfil('admin');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->paginaNaoEncontrada();
        }

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        $model = $this->model('PacoteModel');
        if ($model->deletarPacote((int) $id, (int) $_SESSION['usuario_id'])) {
            $this->mensagem('Pacote excluído com sucesso.');
        } else {
            $this->mensagem('Não foi possível excluir o pacote.');
        }
        $this->redirecionar('admin_pacotes');
    }

    private function pacoteDoPost(?int $id = null)
    {
        $nome = trim($_POST['nome'] ?? '');
        $descricao = trim($_POST['descricao'] ?? '');
        $imagem = trim($_POST['imagem'] ?? '');
        $valor = filter_input(INPUT_POST, 'valor', FILTER_VALIDATE_FLOAT);
        $disponivel = filter_input(INPUT_POST, 'disponivel', FILTER_VALIDATE_INT);
        $categorias = $_POST['categorias'] ?? [];

        if ($nome === '' || $descricao === '' || $imagem === '' || $valor === false || $valor < 0 || $disponivel === false || $disponivel < 0 || !is_array($categorias)) {
            return null;
        }

        $pacote = new Pacote($id);
        $pacote->setNome($nome);
        $pacote->setDescricao($descricao);
        $pacote->setValor((float) $valor);
        $pacote->setImagem($imagem);
        $pacote->setQtdDisponivel((int) $disponivel);
        $pacote->setCategorias(array_values($categorias));
        return $pacote;
    }
}
