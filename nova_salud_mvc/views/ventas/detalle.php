<?php require_once __DIR__ . '/../layout/header.php'; ?>
<div class="card" style="max-width:700px">
  <div class="section-bar">
    <h2>Boleta: <?= $venta['numero_boleta'] ?></h2>
    <span class="badge badge-<?= $venta['estado']==='completada'?'success':'danger' ?>"><?= $venta['estado'] ?></span>
  </div>
  <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:20px;padding:16px;background:var(--gray-50);border-radius:10px">
    <div><span style="font-size:11px;color:var(--gray-400);font-weight:700;display:block">CLIENTE</span><?= htmlspecialchars($venta['cliente']) ?></div>
    <div><span style="font-size:11px;color:var(--gray-400);font-weight:700;display:block">CAJERO</span><?= htmlspecialchars($venta['cajero']) ?></div>
    <div><span style="font-size:11px;color:var(--gray-400);font-weight:700;display:block">MÉTODO DE PAGO</span><?= $venta['metodo_pago'] ?></div>
    <div><span style="font-size:11px;color:var(--gray-400);font-weight:700;display:block">FECHA</span><?= $venta['created_at'] ?></div>
  </div>
  <table><thead><tr><th>Producto</th><th>Presentación</th><th>Cantidad</th><th>Precio unit.</th><th>Subtotal</th></tr></thead>
  <tbody>
  <?php foreach($venta['detalle'] as $d): ?>
  <tr>
    <td style="font-weight:600"><?= htmlspecialchars($d['producto']) ?></td>
    <td style="color:var(--gray-400)"><?= htmlspecialchars($d['presentacion']) ?></td>
    <td><?= $d['cantidad'] ?></td>
    <td>S/ <?= number_format($d['precio_unitario'],2) ?></td>
    <td style="font-weight:700;color:var(--green)">S/ <?= number_format($d['subtotal'],2) ?></td>
  </tr>
  <?php endforeach; ?>
  </tbody></table>
  <div style="text-align:right;margin-top:16px;padding:14px;background:var(--green-xl);border-radius:8px">
    <span style="font-size:18px;font-weight:700;color:var(--green)">Total: S/ <?= number_format($venta['total'],2) ?></span>
  </div>
  <div style="margin-top:18px"><a href="<?= url('venta','index') ?>" class="btn btn-ghost">&#8592; Volver</a></div>
</div>
<?php require_once __DIR__ . '/../layout/footer.php'; ?>
