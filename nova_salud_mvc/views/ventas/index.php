<?php require_once __DIR__ . '/../layout/header.php'; ?>
<div class="card">
  <div class="section-bar">
    <h2>Historial de Ventas</h2>
    <a href="<?= url('venta','nueva') ?>" class="btn btn-primary">+ Nueva Venta</a>
  </div>
  <form method="GET" action="<?= BASE_URL ?>/index.php" class="search-bar">
    <input type="hidden" name="c" value="venta">
    <input type="hidden" name="a" value="index">
    <input type="date" name="fecha" class="form-control" value="<?= $fecha ?>" style="max-width:180px">
    <select name="estado" class="form-control" style="max-width:160px">
      <option value="completada" <?= $estado==='completada'?'selected':'' ?>>Completadas</option>
      <option value="anulada"    <?= $estado==='anulada'?'selected':'' ?>>Anuladas</option>
    </select>
    <button type="submit" class="btn btn-primary">Filtrar</button>
  </form>
  <div class="table-wrap"><table>
    <thead><tr><th>Boleta</th><th>Cliente</th><th>Cajero</th><th>Método</th><th>Total</th><th>Hora</th><th>Estado</th><th>Acciones</th></tr></thead>
    <tbody>
    <?php foreach($ventas as $v): ?>
    <tr>
      <td style="font-family:monospace;font-size:12px"><?= $v['numero_boleta'] ?></td>
      <td><?= htmlspecialchars($v['cliente']) ?></td>
      <td style="color:var(--gray-400)"><?= htmlspecialchars($v['cajero']) ?></td>
      <td><?= $v['metodo_pago'] ?></td>
      <td><strong style="color:var(--green)">S/ <?= number_format($v['total'],2) ?></strong></td>
      <td style="color:var(--gray-400)"><?= date('H:i',strtotime($v['created_at'])) ?></td>
      <td><span class="badge badge-<?= $v['estado']==='completada'?'success':'danger' ?>"><?= $v['estado'] ?></span></td>
      <td><div style="display:flex;gap:6px">
        <a href="<?= url('venta','detalle',['id'=>$v['id']]) ?>" class="btn btn-sm btn-ghost">Ver</a>
        <?php if($v['estado']==='completada'): ?>
        <a href="<?= url('venta','anular',['id'=>$v['id']]) ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Anular esta venta?')">Anular</a>
        <?php endif; ?>
      </div></td>
    </tr>
    <?php endforeach; ?>
    <?php if(empty($ventas)): ?><tr><td colspan="8"><div class="empty"><div class="empty-icon">&#128203;</div><p>Sin ventas en este período.</p></div></td></tr><?php endif; ?>
    </tbody>
  </table></div>
</div>
<?php require_once __DIR__ . '/../layout/footer.php'; ?>
