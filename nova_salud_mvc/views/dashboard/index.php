<?php require_once __DIR__ . '/../layout/header.php'; ?>
<div class="stats-grid">
  <div class="stat-card"><div class="stat-icon green">&#128178;</div><div><div class="stat-label">Ingresos hoy</div><div class="stat-value">S/ <?= number_format($resumen['monto_total']??0,2) ?></div></div></div>
  <div class="stat-card"><div class="stat-icon teal">&#128203;</div><div><div class="stat-label">Ventas hoy</div><div class="stat-value"><?= $resumen['total_ventas']??0 ?></div></div></div>
  <div class="stat-card"><div class="stat-icon amber">&#128200;</div><div><div class="stat-label">IGV generado</div><div class="stat-value">S/ <?= number_format($resumen['igv_total']??0,2) ?></div></div></div>
  <div class="stat-card"><div class="stat-icon red">&#9888;</div><div><div class="stat-label">Alertas activas</div><div class="stat-value"><?= count($alertasActivas) ?></div></div></div>
</div>

<?php if(!empty($stockBajo)): ?>
<div class="alert-banner">
  <span style="font-size:22px">&#9888;&#65039;</span>
  <div>
    <strong style="display:block;font-size:13.5px;color:#92400e"><?= count($stockBajo) ?> producto(s) con stock bajo o agotado</strong>
    <span style="font-size:12.5px;color:#b45309">Revisa el panel de alertas para tomar acción inmediata.</span>
  </div>
  <a href="<?= url('alerta','index') ?>" class="btn btn-sm" style="background:#fed7aa;color:#92400e;margin-left:auto">Ver alertas</a>
</div>
<?php endif; ?>

<div style="display:grid;grid-template-columns:1fr 340px;gap:20px">
  <div class="card">
    <div class="section-bar">
      <h2>Ventas de hoy</h2>
      <a href="<?= url('venta','nueva') ?>" class="btn btn-primary btn-sm">+ Nueva Venta</a>
    </div>
    <?php if(empty($ultimasVentas)): ?>
    <div class="empty"><div class="empty-icon">&#128203;</div><p>Sin ventas registradas hoy.</p></div>
    <?php else: ?>
    <div class="table-wrap"><table>
      <thead><tr><th>Boleta</th><th>Cliente</th><th>Método</th><th>Total</th><th>Hora</th><th>Estado</th></tr></thead>
      <tbody>
      <?php foreach(array_slice($ultimasVentas,0,8) as $v): ?>
      <tr>
        <td style="font-family:monospace;font-size:12px"><?= $v['numero_boleta'] ?></td>
        <td><?= htmlspecialchars($v['cliente']) ?></td>
        <td><?= $v['metodo_pago'] ?></td>
        <td><strong style="color:var(--green)">S/ <?= number_format($v['total'],2) ?></strong></td>
        <td style="color:var(--gray-400)"><?= date('H:i',strtotime($v['created_at'])) ?></td>
        <td><span class="badge badge-<?= $v['estado']==='completada'?'success':'danger' ?>"><?= $v['estado'] ?></span></td>
      </tr>
      <?php endforeach; ?>
      </tbody>
    </table></div>
    <?php endif; ?>
  </div>

  <div class="card">
    <div class="section-bar">
      <h2>Stock crítico</h2>
      <a href="<?= url('producto','index') ?>" class="btn btn-ghost btn-sm">Ver todo</a>
    </div>
    <?php if(empty($stockBajo)): ?>
    <div class="empty"><div class="empty-icon">&#10004;&#65039;</div><p>Inventario en orden</p></div>
    <?php else: ?>
    <div style="display:flex;flex-direction:column;gap:2px">
      <?php foreach(array_slice($stockBajo,0,6) as $p): ?>
      <div style="display:flex;align-items:center;justify-content:space-between;padding:10px 0;border-bottom:1px solid var(--gray-100)">
        <div>
          <div style="font-size:13px;font-weight:600"><?= htmlspecialchars($p['nombre']) ?></div>
          <div style="font-size:11.5px;color:var(--gray-400)"><?= $p['categoria'] ?></div>
        </div>
        <div style="text-align:right">
          <span class="badge badge-<?= $p['nivel_alerta']==='AGOTADO'?'danger':'warning' ?>"><?= $p['stock_actual'] ?> uds.</span>
          <div style="font-size:11px;color:var(--gray-400);margin-top:2px">mín: <?= $p['stock_minimo'] ?></div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
</div>
<?php require_once __DIR__ . '/../layout/footer.php'; ?>
