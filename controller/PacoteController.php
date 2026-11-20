<?php

require_once __DIR__ . '/../model/Pacote.php';

class PacoteController extends Controller {
    // isso aqui funciona igual as rotas do nestjs, so usar a função
    public function index() {
        $pacotes = $this->Model('PacoteModel');
        $data = $pacotes->listarTodosOsPacotes();
        $this->view('pacotes/index', ['pacotes' => $data]);
    }

    public function mostrar($id = null) {
        if (is_numeric($id)) {
            $pacotes = $this->Model('PacoteModel');
            $data = $pacotes->listarUm((int) $id);

            if ($data === null) {
                $this->paginaNaoEncontrada();
                return;
            }

            $this->view('pacotes/mostrar', ['pacote' => $data]);
        } else {
            $this->paginaNaoEncontrada();
        }
    }

    public function criar($pacote = null, $usuarioId = null) {
        $usuarioId = $usuarioId ?? ($_SESSION['usuario_id'] ?? null);

        if (!is_numeric($usuarioId)) {
            http_response_code(403);
            echo 'Você precisa estar logado para cadastrar pacotes.';
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->view('pacotes/criar');
            return;
        }

        $pacote = $pacote ?? $this->pacoteDoPost();
        if ($pacote === null) {
            $this->view('pacotes/criar', ['erro' => 'Preencha todos os campos corretamente.']);
            return;
        }

        $pacotes = $this->Model('PacoteModel');
        $sucesso = $pacotes->cadastrarPacote($pacote, (int) $usuarioId);

        $this->view('pacotes/criar', [
            'pacote' => $pacote,
            'sucesso' => $sucesso,
            'mensagem' => $sucesso
                ? 'Pacote cadastrado com sucesso.'
                : 'Não foi possível cadastrar o pacote. Você precisa ser administrador.'
        ]);
    }

    public function editar($id = null, $novoPacote = null, $usuarioId = null) {
        $usuarioId = $usuarioId ?? ($_SESSION['usuario_id'] ?? null);

        if (!is_numeric($id) || !is_numeric($usuarioId)) {
            $this->paginaNaoEncontrada();
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $pacotes = $this->Model('PacoteModel');
            $pacote = $pacotes->listarUm((int) $id);

            if ($pacote === null) {
                $this->paginaNaoEncontrada();
                return;
            }

            $this->view('pacotes/editar', ['pacote' => $pacote]);
            return;
        }

        $novoPacote = $novoPacote ?? $this->pacoteDoPost((int) $id);
        if ($novoPacote === null) {
            $this->view('pacotes/editar', ['erro' => 'Preencha todos os campos corretamente.']);
            return;
        }

        $pacotes = $this->Model('PacoteModel');
        $sucesso = $pacotes->editarPacote((int) $id, $novoPacote, (int) $usuarioId);

        $this->view('pacotes/editar', [
            'pacote' => $novoPacote,
            'sucesso' => $sucesso,
            'mensagem' => $sucesso
                ? 'Pacote alterado com sucesso.'
                : 'Não foi possível alterar o pacote. Você precisa ser administrador.'
        ]);
    }

    public function deletar($id = null, $usuarioId = null) {
        $usuarioId = $usuarioId ?? ($_SESSION['usuario_id'] ?? null);

        if (is_numeric($id) && is_numeric($usuarioId)) {
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                $this->view('pacotes/deletar', ['id' => (int) $id]);
                return;
            }

            $pacotes = $this->Model('PacoteModel');
            $sucesso = $pacotes->deletarPacote((int) $id, (int) $usuarioId);

            $this->view('pacotes/deletar', [
                'sucesso' => $sucesso,
                'mensagem' => $sucesso
                    ? 'Pacote excluído com sucesso.'
                    : 'Não foi possível excluir o pacote. Você precisa ser administrador.'
            ]);
        } else {
            $this->paginaNaoEncontrada();
        }
    }
    
    private function pacoteDoPost(?int $id = null): ?Pacote {
        $nome = trim($_POST['nome'] ?? '');
        $descricao = trim($_POST['descricao'] ?? '');
        $imagem = trim($_POST['imagem'] ?? '');
        $valor = filter_var($_POST['valor'] ?? null, FILTER_VALIDATE_FLOAT);
        $disponivel = filter_var($_POST['disponivel'] ?? null, FILTER_VALIDATE_INT);
        $categorias = $_POST['categorias'] ?? [];

        if (
            $nome === ''
            || $descricao === ''
            || $imagem === ''
            || $valor === false
            || $valor < 0
            || $disponivel === false
            || $disponivel < 0
            || !is_array($categorias)
        ) {
            return null;
        }

        $categorias = array_values(array_filter(array_map('trim', $categorias)));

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
 