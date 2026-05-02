<?php require_once __DIR__ . '/../layout/header.php'; ?>
<div class="card">
  <div class="section-bar">
    <h2>Inventario de Productos</h2>
    <a href="<?= url('producto','crear') ?>" class="btn btn-primary">+ Nuevo Producto</a>
  </div>
  <form method="GET" action="<?= BASE_URL ?>/index.php" class="search-bar">
    <input type="hidden" name="c" value="producto">
    <input type="hidden" name="a" value="index">
    <input type="text" name="buscar" class="form-control" style="max-width:300px" placeholder="Buscar nombre o código..." value="<?= htmlspecialchars($buscar) ?>">
    <select name="categoria_id" class="form-control" style="max-width:200px">
      <option value="0">Todas las categorías</option>
      <?php foreach($categorias as $cat): ?>
      <option value="<?= $cat['id'] ?>" <?= $categoriaId==$cat['id']?'selected':'' ?>><?= htmlspecialchars($cat['nombre']) ?></option>
      <?php endforeach; ?>
    </select>
    <button type="submit" class="btn btn-primary">Filtrar</button>
  </form>
  <div class="table-wrap"><table>
    <thead><tr><th>Código</th><th>Producto</th><th>Categoría</th><th>Precio venta</th><th>Stock</th><th>Vencimiento</th><th>Receta</th><th>Acciones</th></tr></thead>
    <tbody>
    <?php foreach($productos as $p):
      $sc = $p['stock_actual']==0?'stock-out':($p['stock_actual']<=$p['stock_minimo']?'stock-low':'stock-ok'); ?>
    <tr>
      <td style="font-family:monospace;font-size:12px;color:var(--gray-400)"><?= $p['codigo_barras']??'—' ?></td>
      <td><div style="font-weight:600"><?= htmlspecialchars($p['nombre']) ?></div><div style="font-size:11.5px;color:var(--gray-400)"><?= $p['presentacion'] ?> <?= $p['concentracion'] ?></div></td>
      <td><span class="badge badge-info"><?= htmlspecialchars($p['categoria']??'—') ?></span></td>
      <td style="font-weight:700;color:var(--green)">S/ <?= number_format($p['precio_venta'],2) ?></td>
      <td><div class="stock-bar"><div class="stock-dot <?= $sc ?>"></div><strong><?= $p['stock_actual'] ?></strong><span style="color:var(--gray-400);font-size:12px">/ mín <?= $p['stock_minimo'] ?></span></div></td>
      <td style="font-size:12.5px"><?= $p['fecha_vencimiento']?date('d/m/Y',strtotime($p['fecha_vencimiento'])):'—' ?></td>
      <td><?= $p['requiere_receta']?'<span class="badge badge-warning">Sí</span>':'<span style="color:var(--gray-400);font-size:12px">No</span>' ?></td>
      <td><div style="display:flex;gap:6px">
        <a href="<?= url('producto','editar',['id'=>$p['id']]) ?>" class="btn btn-sm btn-ghost">Editar</a>
        <a href="<?= url('producto','eliminar',['id'=>$p['id']]) ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Desactivar?')">Baja</a>
      </div></td>
    </tr>
    <?php endforeach; ?>
    <?php if(empty($productos)): ?><tr><td colspan="8"><div class="empty"><div class="empty-icon">&#128230;</div><p>No se encontraron productos.</p></div></td></tr><?php endif; ?>
    </tbody>
  </table></div>
</div>
<?php require_once __DIR__ . '/../layout/footer.php'; ?>
