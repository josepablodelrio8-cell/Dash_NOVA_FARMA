<?php
require_once __DIR__ . '/../models/VentaModel.php';
require_once __DIR__ . '/../models/ProductoModel.php';

class VentaController {
    private VentaModel $model;
    public function __construct() { $this->model = new VentaModel(); }

    public function index(): void {
        requireAuth();
        $fecha  = $_GET['fecha']  ?? date('Y-m-d');
        $estado = $_GET['estado'] ?? 'completada';
        $ventas = $this->model->listar($fecha, $estado);
        view('ventas/index', compact('ventas','fecha','estado'));
    }

    public function nueva(): void {
        requireAuth();
        $productos   = (new ProductoModel())->listar();
        $metodosPago = $this->model->metodosPago();
        view('ventas/nueva', compact('productos','metodosPago'));
    }

    public function registrar(): void {
        requireAuth();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('venta','nueva');
        $items = json_decode($_POST['items_json'] ?? '[]', true);
        if (empty($items)) { flash('error','Agrega al menos un producto.'); redirect('venta','nueva'); }
        $usuario   = usuarioActual();
        $resultado = $this->model->registrar($_POST, $items, $usuario['id']);
        if ($resultado['ok']) {
            flash('success', "Venta registrada. Boleta: {$resultado['boleta']} | Total: S/ {$resultado['total']}");
            redirect('venta', 'index');
        } else {
            flash('error', $resultado['error']);
            redirect('venta', 'nueva');
        }
    }

    public function detalle(): void {
        requireAuth();
        $id    = (int)($_GET['id'] ?? 0);
        $venta = $this->model->buscarPorId($id);
        if (!$venta) { flash('error','Venta no encontrada'); redirect('venta','index'); }
        view('ventas/detalle', compact('venta'));
    }

    public function anular(): void {
        requireRol(['admin','farmaceutico']);
        $this->model->anular((int)($_GET['id'] ?? 0));
        flash('success', 'Venta anulada y stock restaurado.');
        redirect('venta', 'index');
    }
}
