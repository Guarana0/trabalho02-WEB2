<?php

class PacoteController extends Controller {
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
}
