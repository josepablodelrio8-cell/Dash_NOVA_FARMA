<?php
require_once __DIR__ . '/../models/ProductoModel.php';

class ProductoController {
    private ProductoModel $model;
    public function __construct() { $this->model = new ProductoModel(); }

    public function index(): void {
        requireAuth();
        $buscar      = $_GET['buscar'] ?? '';
        $categoriaId = (int)($_GET['categoria_id'] ?? 0);
        $productos   = $this->model->listar($buscar, $categoriaId);
        $categorias  = $this->model->categorias();
        view('productos/index', compact('productos','categorias','buscar','categoriaId'));
    }

    public function crear(): void {
        requireRol(['admin','farmaceutico']);
        $categorias   = $this->model->categorias();
        $laboratorios = $this->model->laboratorios();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model->crear($_POST);
            flash('success', 'Producto creado correctamente.');
            redirect('producto', 'index');
        }
        view('productos/form', compact('categorias','laboratorios'));
    }

    public function editar(): void {
        requireRol(['admin','farmaceutico']);
        $id           = (int)($_GET['id'] ?? 0);
        $producto     = $this->model->buscarPorId($id);
        if (!$producto) { flash('error','Producto no encontrado'); redirect('producto','index'); }
        $categorias   = $this->model->categorias();
        $laboratorios = $this->model->laboratorios();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model->actualizar($id, $_POST);
            flash('success', 'Producto actualizado.');
            redirect('producto', 'index');
        }
        view('productos/form', compact('producto','categorias','laboratorios'));
    }

    public function eliminar(): void {
        requireRol(['admin']);
        $this->model->eliminar((int)($_GET['id'] ?? 0));
        flash('success', 'Producto desactivado.');
        redirect('producto', 'index');
    }
}
