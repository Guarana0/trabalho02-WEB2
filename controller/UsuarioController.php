<?php

class UsuarioController extends Controller {
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->view('login');
            return;
        }

        $email = trim($_POST['email'] ?? '');
        $senha = $_POST['senha'] ?? '';

        if ($email === '' || $senha === '') {
            $this->view('login', ['erro' => 'Informe o e-mail e a senha.']);
            return;
        }

        $usuarioModel = $this->Model('UsuarioModel');
        $usuario = $usuarioModel->autenticar($email, $senha);

        if ($usuario === false) {
            $this->view('login', ['erro' => 'E-mail ou senha inválidos.']);
            return;
        }

        session_regenerate_id(true);
        $_SESSION['usuario_id'] = (int) $usuario['id'];
        $_SESSION['usuario_nome'] = $usuario['nome'];
        $_SESSION['usuario_email'] = $email;

        header('Location: index.php');
        exit();
    }

    public function logout() {
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        session_destroy();
        header('Location: index.php?controller=usuario&action=login');
        exit();
    }
}