<?php
require_once __DIR__ . '/../models/ClienteModel.php';

class ClienteController {
    private ClienteModel $model;

    public function __construct() {
        $this->model = new ClienteModel();
    }

    // Listado + búsqueda
    public function index(): void {
        requireAuth();
        $buscar   = trim($_GET['buscar'] ?? '');
        $clientes = $buscar
            ? $this->model->buscar($buscar)
            : $this->model->listarTodos();
        view('clientes/index', compact('clientes', 'buscar'));
    }

    // Registrar nuevo cliente (desde el modal)
    public function registrar(): void {
        requireAuth();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('cliente', 'index');
        }

        if (empty($_POST['nombre']) || empty($_POST['apellido'])) {
            flash('error', 'Nombre y apellido son obligatorios.');
            redirect('cliente', 'index');
        }

        // Verificar DNI duplicado
        if (!empty($_POST['dni'])) {
            $existe = $this->model->buscarPorDni(trim($_POST['dni']));
            if ($existe) {
                flash('error', 'Ya existe un cliente con ese DNI.');
                redirect('cliente', 'index');
            }
        }

        $this->model->crear($_POST);
        flash('success', 'Cliente registrado correctamente.');
        redirect('cliente', 'index');
    }

    // Búsqueda por DNI (AJAX desde Nueva Venta)
    public function buscarDni(): void {
        requireAuth();
        header('Content-Type: application/json');
        $dni     = trim($_GET['dni'] ?? '');
        $cliente = $this->model->buscarPorDni($dni);
        echo json_encode(['cliente' => $cliente]);
        exit;
    }
}
