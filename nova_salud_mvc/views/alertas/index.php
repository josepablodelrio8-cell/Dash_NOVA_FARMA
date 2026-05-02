<?php require_once __DIR__ . '/../layout/header.php'; ?>
<div class="card">
  <div class="card-title">Alertas de Stock Activas</div>
  <?php if(empty($alertas)): ?>
  <div class="empty"><div class="empty-icon">&#10004;&#65039;</div><p>No hay alertas activas. ¡Inventario en orden!</p></div>
  <?php else: ?>
  <div class="table-wrap"><table>
    <thead><tr><th>Producto</th><th>Tipo</th><th>Mensaje</th><th>Stock actual</th><th>Mínimo</th><th>Fecha</th><th>Acción</th></tr></thead>
    <tbody>
    <?php foreach($alertas as $al): ?>
    <tr>
      <td style="font-weight:600"><?= htmlspecialchars($al['producto']) ?></td>
      <td><span class="badge badge-<?= $al['tipo_alerta']==='agotado'?'danger':'warning' ?>"><?= strtoupper($al['tipo_alerta']) ?></span></td>
      <td style="font-size:13px"><?= htmlspecialchars($al['mensaje']) ?></td>
      <td><div class="stock-bar"><div class="stock-dot <?= $al['stock_actual']==0?'stock-out':'stock-low' ?>"></div><strong><?= $al['stock_actual'] ?></strong></div></td>
      <td style="color:var(--gray-400)"><?= $al['stock_minimo'] ?></td>
      <td style="font-size:12px;color:var(--gray-400)"><?= date('d/m/Y H:i',strtotime($al['created_at'])) ?></td>
      <td><a href="<?= url('alerta','resolver',['id'=>$al['id']]) ?>" class="btn btn-sm btn-primary" onclick="return confirm('¿Marcar como resuelta?')">Resolver</a></td>
    </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
  <?php endif; ?>
</div>
<?php require_once __DIR__ . '/../layout/footer.php'; ?>
