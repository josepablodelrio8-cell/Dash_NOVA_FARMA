<?php
require_once __DIR__ . '/../models/VentaModel.php';
require_once __DIR__ . '/../models/AlertaModel.php';
require_once __DIR__ . '/../models/ProductoModel.php';

class DashboardController {
    public function index(): void {
        requireAuth();
        $ventas    = new VentaModel();
        $alertas   = new AlertaModel();
        $productos = new ProductoModel();
        $resumen        = $ventas->resumenHoy();
        $alertasActivas = $alertas->listarActivas();
        $stockBajo      = $productos->alertasStock();
        $ultimasVentas  = $ventas->listar(date('Y-m-d'));
        view('dashboard/index', compact('resumen','alertasActivas','stockBajo','ultimasVentas'));
    }
}
