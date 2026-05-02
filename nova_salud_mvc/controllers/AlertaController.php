<?php
require_once __DIR__ . '/../models/AlertaModel.php';

class AlertaController {
    private AlertaModel $model;
    public function __construct() { $this->model = new AlertaModel(); }

    public function index(): void {
        requireAuth();
        $alertas = $this->model->listarActivas();
        view('alertas/index', compact('alertas'));
    }

    public function resolver(): void {
        requireRol(['admin','farmaceutico']);
        $this->model->resolver((int)($_GET['id'] ?? 0));
        flash('success', 'Alerta marcada como resuelta.');
        redirect('alerta', 'index');
    }
}
