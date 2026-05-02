<?php
require_once __DIR__ . '/../models/UsuarioModel.php';

class AuthController {
    private UsuarioModel $model;

    public function __construct() {
        $this->model = new UsuarioModel();
    }

    public function login(): void {
        if (estaAutenticado()) redirect('dashboard');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email    = trim($_POST['email'] ?? '');
            $password = trim($_POST['password'] ?? '');
            $usuario  = $this->model->buscarPorEmail($email);

            if ($usuario && (int)$usuario['activo'] === 1 
                && password_verify($password, $usuario['password_hash'])) 
            {
                $this->model->actualizarLogin($usuario['id']);
                $_SESSION['usuario'] = [
                    'id'     => $usuario['id'],
                    'nombre' => $usuario['nombre'] . ' ' . $usuario['apellido'],
                    'email'  => $usuario['email'],
                    'rol'    => $usuario['rol'],
                ];
                redirect('dashboard');
            }
            flash('error', 'Correo o contraseña incorrectos.');
        }
        view('auth/login');
    }

    public function logout(): void {
        session_destroy();
        redirect('auth', 'login');
    }
}