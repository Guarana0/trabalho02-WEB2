<?php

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
            $this->view('pacotes/mostrar', ['pacote' => $data]);
        } else {
            $this->paginaNaoEncontrada();
        }
    }

    public function criar($pacote, $usuarioId) {
        if (is_numeric($usuarioId) && $pacote != null) {
            $pacotes = $this->Model('PacoteModel');
            $data = $pacotes->cadastrarPacote($pacote, (int) $usuarioId);
            $this->view('pacotes/criar', ['pacote' => $data]);
        } else {
            $this->paginaNaoEncontrada();
        }
    }

    public function editar($id, $novoPacote, $usuarioId) {
        if (is_numeric($id, $usuarioId) && $novoPacote != null) {
            $pacotes = $this->Model('PacoteModel');
            $data = $pacotes->editarPacote((int) $id ,$novoPacote, (int) $usuarioId);
            $this->view('pacotes/editar', ['pacote' => $data]);
        } else {
            $this->paginaNaoEncontrada();
        }
    }

    public function deletar() {

    }
}
