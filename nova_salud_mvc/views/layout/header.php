<?php
require_once __DIR__ . '/../../models/AlertaModel.php';
$user     = usuarioActual();
$flash    = getFlash();
$alModel  = new AlertaModel();
$nAlertas = $alModel->contarActivas();
$c        = $_GET['c'] ?? '';
$a        = $_GET['a'] ?? '';
$ruta     = "$c/$a";
function activo(string $ctrl, string $accion = ''): string {
    global $c, $a;
    if ($accion) return ($c===$ctrl && $a===$accion) ? 'active' : '';
    return $c===$ctrl ? 'active' : '';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Nova Salud — Sistema de Gestión</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Sora:wght@300;600;700&display=swap" rel="stylesheet">
<style>
:root{
  --green:#0d6e3f;--green-l:#16a05b;--green-xl:#e8f7ef;
  --teal:#0891b2;--teal-l:#e0f7fd;
  --red:#dc2626;--red-l:#fef2f2;
  --amber:#d97706;--amber-l:#fffbeb;
  --gray-50:#f8fafc;--gray-100:#f1f5f9;--gray-200:#e2e8f0;
  --gray-400:#94a3b8;--gray-600:#475569;--gray-800:#1e293b;
  --white:#fff;--sidebar:240px;
  --font-head:'Sora',sans-serif;--font-body:'Plus Jakarta Sans',sans-serif;
  --shadow:0 1px 3px rgba(0,0,0,.08),0 4px 16px rgba(0,0,0,.06);--radius:12px;
}
*{margin:0;padding:0;box-sizing:border-box}
body{font-family:var(--font-body);background:var(--gray-50);color:var(--gray-800);font-size:14px;display:flex;min-height:100vh}
a{text-decoration:none;color:inherit}
.sidebar{width:var(--sidebar);min-width:var(--sidebar);background:var(--gray-800);display:flex;flex-direction:column;position:fixed;top:0;left:0;height:100vh;z-index:100}
.sidebar-brand{padding:24px 20px 20px;border-bottom:1px solid rgba(255,255,255,.08)}
.logo{font-family:var(--font-head);font-size:19px;font-weight:700;color:#fff;display:flex;align-items:center;gap:10px}
.logo-dot{width:32px;height:32px;background:var(--green-l);border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:15px;flex-shrink:0}
.tagline{font-size:11px;color:var(--gray-400);margin-top:4px;padding-left:42px}
.sidebar-nav{flex:1;padding:14px 12px;overflow-y:auto}
.nav-section{font-size:10px;font-weight:700;color:var(--gray-400);letter-spacing:.08em;text-transform:uppercase;padding:12px 8px 5px;margin-top:6px}
.nav-item{display:flex;align-items:center;gap:10px;padding:9px 12px;border-radius:8px;color:rgba(255,255,255,.6);font-size:13px;font-weight:500;transition:all .15s;margin-bottom:2px;cursor:pointer}
.nav-item:hover{background:rgba(255,255,255,.07);color:#fff}
.nav-item.active{background:var(--green);color:#fff}
.nav-item svg{width:17px;height:17px;flex-shrink:0;opacity:.8}
.nav-item.active svg{opacity:1}
.badge-nav{background:var(--red);color:#fff;border-radius:20px;padding:1px 7px;font-size:11px;font-weight:700;margin-left:auto}
.sidebar-user{padding:14px 16px;border-top:1px solid rgba(255,255,255,.08);display:flex;align-items:center;gap:10px}
.user-avatar{width:34px;height:34px;border-radius:50%;background:var(--green);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:13px;flex-shrink:0}
.user-info .name{color:#fff;font-size:13px;font-weight:600}
.user-info .role{color:var(--gray-400);font-size:11px;text-transform:capitalize}
.logout-btn{margin-left:auto;color:var(--gray-400);font-size:11px;padding:4px 8px;border-radius:6px;transition:all .15s}
.logout-btn:hover{background:rgba(255,255,255,.08);color:#fff}
.main{margin-left:var(--sidebar);flex:1;display:flex;flex-direction:column;min-height:100vh}
.topbar{background:var(--white);border-bottom:1px solid var(--gray-200);padding:0 28px;height:60px;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:50}
.topbar-title{font-family:var(--font-head);font-size:16px;font-weight:600}
.topbar-date{font-size:12px;color:var(--gray-400)}
.content{padding:24px 28px;flex:1}
.flash{padding:12px 16px;border-radius:10px;margin-bottom:20px;font-size:13.5px;font-weight:500;display:flex;align-items:center;gap:10px}
.flash-success{background:#dcfce7;color:#166534;border:1px solid #bbf7d0}
.flash-error{background:#fee2e2;color:#991b1b;border:1px solid #fecaca}
.card{background:var(--white);border-radius:var(--radius);box-shadow:var(--shadow);padding:22px}
.card-title{font-family:var(--font-head);font-size:15px;font-weight:600;margin-bottom:18px}
.stats-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:24px}
.stat-card{background:var(--white);border-radius:var(--radius);box-shadow:var(--shadow);padding:20px;display:flex;align-items:flex-start;gap:14px}
.stat-icon{width:46px;height:46px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:20px;flex-shrink:0}
.stat-icon.green{background:var(--green-xl);color:var(--green)}
.stat-icon.teal{background:var(--teal-l);color:var(--teal)}
.stat-icon.red{background:var(--red-l);color:var(--red)}
.stat-icon.amber{background:var(--amber-l);color:var(--amber)}
.stat-label{font-size:11px;color:var(--gray-400);font-weight:700;letter-spacing:.04em;text-transform:uppercase;margin-bottom:4px}
.stat-value{font-family:var(--font-head);font-size:24px;font-weight:700}
.table-wrap{overflow-x:auto}
table{width:100%;border-collapse:collapse}
th{font-size:11px;font-weight:700;color:var(--gray-400);text-transform:uppercase;letter-spacing:.06em;padding:10px 14px;background:var(--gray-50);border-bottom:1px solid var(--gray-200);white-space:nowrap}
td{padding:12px 14px;border-bottom:1px solid var(--gray-100);font-size:13.5px;color:var(--gray-600)}
tr:last-child td{border-bottom:none}
tr:hover td{background:var(--gray-50)}
.badge{display:inline-flex;align-items:center;padding:3px 10px;border-radius:20px;font-size:11.5px;font-weight:600}
.badge-success{background:#dcfce7;color:#166534}
.badge-danger{background:#fee2e2;color:#991b1b}
.badge-warning{background:#fef9c3;color:#854d0e}
.badge-info{background:#dbeafe;color:#1e40af}
.btn{display:inline-flex;align-items:center;gap:6px;padding:8px 16px;border-radius:8px;font-size:13.5px;font-weight:600;cursor:pointer;border:none;transition:all .15s}
.btn:hover{opacity:.88;transform:translateY(-1px)}
.btn-primary{background:var(--green);color:#fff}
.btn-teal{background:var(--teal);color:#fff}
.btn-danger{background:var(--red);color:#fff}
.btn-ghost{background:var(--gray-100);color:var(--gray-800)}
.btn-sm{padding:5px 10px;font-size:12.5px}
.form-grid{display:grid;grid-template-columns:1fr 1fr;gap:16px}
.form-grid-3{display:grid;grid-template-columns:1fr 1fr 1fr;gap:16px}
.form-group{display:flex;flex-direction:column;gap:5px}
.form-group label{font-size:12px;font-weight:700;color:var(--gray-600);letter-spacing:.03em}
.form-control{padding:9px 13px;border:1.5px solid var(--gray-200);border-radius:8px;font-family:var(--font-body);font-size:13.5px;color:var(--gray-800);transition:border-color .15s}
.form-control:focus{outline:none;border-color:var(--green)}
textarea.form-control{resize:vertical;min-height:80px}
.section-bar{display:flex;align-items:center;justify-content:space-between;margin-bottom:18px}
.section-bar h2{font-family:var(--font-head);font-size:15px;font-weight:600}
.alert-banner{background:#fff7ed;border:1.5px solid #fed7aa;border-radius:10px;padding:14px 18px;display:flex;align-items:center;gap:12px;margin-bottom:20px}
.empty{text-align:center;padding:48px 20px;color:var(--gray-400)}
.empty .empty-icon{font-size:40px;margin-bottom:12px}
.search-bar{display:flex;gap:10px;margin-bottom:18px}
.stock-bar{display:flex;align-items:center;gap:8px}
.stock-dot{width:8px;height:8px;border-radius:50%;flex-shrink:0}
.stock-ok{background:#22c55e}.stock-low{background:#f59e0b}.stock-out{background:#ef4444}
</style>
</head>
<body>
<aside class="sidebar">
  <div class="sidebar-brand">
    <div class="logo"><div class="logo-dot">&#x2695;</div>Nova Salud</div>
    <div class="tagline">Sistema de Gestión Farmacéutica</div>
  </div>
  <nav class="sidebar-nav">
    <div class="nav-section">Principal</div>
    <a href="<?= url('dashboard') ?>" class="nav-item <?= activo('dashboard') ?>">
      <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
      Dashboard
    </a>
    <div class="nav-section">Ventas</div>
    <a href="<?= url('venta','nueva') ?>" class="nav-item <?= activo('venta','nueva') ?>">
      <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
      Nueva Venta
    </a>
    <a href="<?= url('venta','index') ?>" class="nav-item <?= activo('venta','index') ?>">
      <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
      Historial de Ventas
    </a>
    <div class="nav-section">Inventario</div>
    <a href="<?= url('producto','index') ?>" class="nav-item <?= activo('producto','index') ?>">
      <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
      Productos
    </a>
    <a href="<?= url('producto','crear') ?>" class="nav-item <?= activo('producto','crear') ?>">
      <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
      Agregar Producto
    </a>
    <div class="nav-section">Alertas</div>
    <a href="<?= url('alerta','index') ?>" class="nav-item <?= activo('alerta') ?>">
      <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
      Alertas de Stock
      <?php if($nAlertas > 0): ?><span class="badge-nav"><?= $nAlertas ?></span><?php endif; ?>
    </a>
    <div class="nav-section">Clientes</div>
    <a href="<?= url('cliente','index') ?>" class="nav-item <?= activo('cliente') ?>">
      <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
      Clientes
    </a>
  </nav>
  <div class="sidebar-user">
    <div class="user-avatar"><?= strtoupper(substr($user['nombre'],0,2)) ?></div>
    <div class="user-info">
      <div class="name"><?= explode(' ',$user['nombre'])[0] ?></div>
      <div class="role"><?= $user['rol'] ?></div>
    </div>
    <a href="<?= url('auth','logout') ?>" class="logout-btn">Salir</a>
  </div>
</aside>
<div class="main">
  <header class="topbar">
    <span class="topbar-title">
      <?php $titles=['dashboard'=>'Panel Principal','venta/nueva'=>'Nueva Venta','venta/index'=>'Historial de Ventas','producto/index'=>'Inventario','producto/crear'=>'Nuevo Producto','producto/editar'=>'Editar Producto','alerta/index'=>'Alertas de Stock','cliente/index'=>'Clientes'];
      echo $titles["$c/$a"] ?? $titles[$c] ?? 'Nova Salud'; ?>
    </span>
    <span class="topbar-date"><?= date('d M Y, H:i') ?></span>
  </header>
  <div class="content">
  <?php if($flash): ?>
  <div class="flash flash-<?= $flash['tipo']==='success'?'success':'error' ?>">
    <?= $flash['tipo']==='success'?'✓':'✕' ?> <?= htmlspecialchars($flash['mensaje']) ?>
  </div>
  <?php endif; ?>
