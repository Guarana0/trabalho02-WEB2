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
        $model = $this->model('PacoteModel');
        $categorias = $this->buscarCategorias($model);

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->render('admin_pacote_form', [
                'pacote' => null,
                'categorias' => $categorias,
                'categoriasSelecionadas' => []
            ]);
            return;
        }

        $pacote = $this->pacoteDoPost();
        if (!$pacote) {
            $this->render('admin_pacote_form', [
                'pacote' => null,
                'categorias' => $categorias,
                'categoriasSelecionadas' => [],
                'erro' => 'Preencha todos os campos.'
            ]);
            return;
        }

        if ($model->cadastrarPacote($pacote, (int) $_SESSION['usuario_id'])) {
            $this->mensagem('Pacote cadastrado com sucesso.');
            $this->redirecionar('admin_pacotes');
        }
        $this->render('admin_pacote_form', [
            'pacote' => null,
            'categorias' => $categorias,
            'categoriasSelecionadas' => (array) $pacote->getCategorias(),
            'erro' => 'Não foi possível cadastrar.'
        ]);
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

        $categorias = $this->buscarCategorias($model);
        $categoriasSelecionadas = $this->extrairIdsCategorias($pacote);

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->render('admin_pacote_form', [
                'pacote' => $pacote,
                'categorias' => $categorias,
                'categoriasSelecionadas' => $categoriasSelecionadas
            ]);
            return;
        }

        $novoPacote = $this->pacoteDoPost((int) $id);
        if (!$novoPacote) {
            $this->render('admin_pacote_form', [
                'pacote' => $pacote,
                'categorias' => $categorias,
                'categoriasSelecionadas' => $categoriasSelecionadas,
                'erro' => 'Preencha todos os campos.'
            ]);
            return;
        }

        if ($model->editarPacote((int) $id, $novoPacote, (int) $_SESSION['usuario_id'])) {
            $this->mensagem('Pacote alterado com sucesso.');
            $this->redirecionar('admin_pacotes');
        }
        $this->render('admin_pacote_form', [
            'pacote' => $pacote,
            'categorias' => $categorias,
            'categoriasSelecionadas' => (array) $novoPacote->getCategorias(),
            'erro' => 'Não foi possível alterar.'
        ]);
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

    private function buscarCategorias(object $pacoteModel): array
    {
        if (method_exists($pacoteModel, 'listarCategorias')) {
            return (array) $pacoteModel->listarCategorias();
        }

        if (class_exists('CategoriaModel')) {
            $catModel = $this->model('CategoriaModel');
            foreach (['listarTodas', 'listarTodos', 'buscarTodos'] as $metodo) {
                if (method_exists($catModel, $metodo)) {
                    return (array) $catModel->$metodo();
                }
            }
        }

        return [];
    }

    private function extrairIdsCategorias(object $pacote): array
    {
        if (!method_exists($pacote, 'getCategorias')) {
            return [];
        }

        $ids = [];
        foreach ((array) $pacote->getCategorias() as $cat) {
            if (is_array($cat) && isset($cat['id'])) {
                $ids[] = (int) $cat['id'];
            } elseif (is_array($cat) && isset($cat['categoria_id'])) {
                $ids[] = (int) $cat['categoria_id'];
            } elseif (is_object($cat) && method_exists($cat, 'getId')) {
                $ids[] = (int) $cat->getId();
            } elseif (is_numeric($cat)) {
                $ids[] = (int) $cat;
            }
        }

        return $ids;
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
        $pacote->setCategorias($categorias);
        return $pacote;
    }
}