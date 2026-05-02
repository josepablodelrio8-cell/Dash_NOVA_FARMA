<?php require_once __DIR__ . '/../layout/header.php';
$esEdicion = isset($producto); ?>
<div class="card" style="max-width:820px">
  <div class="card-title"><?= $esEdicion?'Editar Producto':'Nuevo Producto' ?></div>
  <form method="POST">
    <div class="form-grid" style="margin-bottom:16px">
      <div class="form-group"><label>NOMBRE DEL PRODUCTO *</label><input type="text" name="nombre" class="form-control" required value="<?= htmlspecialchars($producto['nombre']??'') ?>"></div>
      <div class="form-group"><label>CÓDIGO DE BARRAS</label><input type="text" name="codigo_barras" class="form-control" value="<?= htmlspecialchars($producto['codigo_barras']??'') ?>"></div>
    </div>
    <div class="form-grid" style="margin-bottom:16px">
      <div class="form-group"><label>CATEGORÍA</label>
        <select name="categoria_id" class="form-control"><option value="">— Seleccionar —</option>
          <?php foreach($categorias as $cat): ?><option value="<?= $cat['id'] ?>" <?= ($producto['categoria_id']??'')==$cat['id']?'selected':'' ?>><?= htmlspecialchars($cat['nombre']) ?></option><?php endforeach; ?>
        </select>
      </div>
      <div class="form-group"><label>LABORATORIO</label>
        <select name="laboratorio_id" class="form-control"><option value="">— Seleccionar —</option>
          <?php foreach($laboratorios as $lab): ?><option value="<?= $lab['id'] ?>" <?= ($producto['laboratorio_id']??'')==$lab['id']?'selected':'' ?>><?= htmlspecialchars($lab['nombre']) ?></option><?php endforeach; ?>
        </select>
      </div>
    </div>
    <div class="form-grid-3" style="margin-bottom:16px">
      <div class="form-group"><label>PRINCIPIO ACTIVO</label><input type="text" name="principio_activo" class="form-control" value="<?= htmlspecialchars($producto['principio_activo']??'') ?>"></div>
      <div class="form-group"><label>PRESENTACIÓN</label><input type="text" name="presentacion" class="form-control" placeholder="Tabletas, Jarabe..." value="<?= htmlspecialchars($producto['presentacion']??'') ?>"></div>
      <div class="form-group"><label>CONCENTRACIÓN</label><input type="text" name="concentracion" class="form-control" placeholder="500mg, 250ml..." value="<?= htmlspecialchars($producto['concentracion']??'') ?>"></div>
    </div>
    <div class="form-grid-3" style="margin-bottom:16px">
      <div class="form-group"><label>PRECIO COMPRA (S/) *</label><input type="number" step="0.01" name="precio_compra" class="form-control" required value="<?= $producto['precio_compra']??'' ?>"></div>
      <div class="form-group"><label>PRECIO VENTA (S/) *</label><input type="number" step="0.01" name="precio_venta" class="form-control" required value="<?= $producto['precio_venta']??'' ?>"></div>
      <div class="form-group"><label>FECHA DE VENCIMIENTO</label><input type="date" name="fecha_vencimiento" class="form-control" value="<?= $producto['fecha_vencimiento']??'' ?>"></div>
    </div>
    <div class="form-grid-3" style="margin-bottom:16px">
      <div class="form-group"><label>STOCK ACTUAL *</label><input type="number" name="stock_actual" class="form-control" required value="<?= $producto['stock_actual']??0 ?>"></div>
      <div class="form-group"><label>STOCK MÍNIMO (ALERTA)</label><input type="number" name="stock_minimo" class="form-control" value="<?= $producto['stock_minimo']??10 ?>"></div>
      <div class="form-group"><label>STOCK MÁXIMO</label><input type="number" name="stock_maximo" class="form-control" value="<?= $producto['stock_maximo']??200 ?>"></div>
    </div>
    <div class="form-group" style="margin-bottom:16px"><label>DESCRIPCIÓN</label><textarea name="descripcion" class="form-control"><?= htmlspecialchars($producto['descripcion']??'') ?></textarea></div>
    <div style="margin-bottom:20px">
      <label style="display:flex;align-items:center;gap:8px;cursor:pointer;font-size:13.5px;color:var(--gray-600)">
        <input type="checkbox" name="requiere_receta" value="1" <?= ($producto['requiere_receta']??0)?'checked':'' ?>>
        Requiere receta médica
      </label>
    </div>
    <div style="display:flex;gap:10px">
      <button type="submit" class="btn btn-primary"><?= $esEdicion?'Actualizar Producto':'Guardar Producto' ?></button>
      <a href="<?= url('producto','index') ?>" class="btn btn-ghost">Cancelar</a>
    </div>
  </form>
</div>
<?php require_once __DIR__ . '/../layout/footer.php'; ?>
