<?php require_once __DIR__ . '/../layout/header.php'; ?>

<style>
.modal-overlay{display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,.5);z-index:999;align-items:center;justify-content:center}
.modal-overlay.open{display:flex}
.modal{background:#fff;border-radius:14px;padding:28px;width:100%;max-width:560px;box-shadow:0 20px 60px rgba(0,0,0,.2);animation:slideUp .2s ease}
@keyframes slideUp{from{transform:translateY(20px);opacity:0}to{transform:translateY(0);opacity:1}}
.modal-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:20px}
.modal-header h3{font-family:var(--font-head);font-size:17px;font-weight:600}
.modal-close{background:none;border:none;font-size:22px;cursor:pointer;color:var(--gray-400);line-height:1}
.modal-close:hover{color:var(--gray-800)}
.avatar{width:38px;height:38px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:13px;flex-shrink:0}
</style>

<div class="card">
  <div class="section-bar">
    <h2>Clientes Registrados</h2>
    <button onclick="abrirModal()" class="btn btn-primary">+ Registrar Cliente</button>
  </div>

  <!-- Buscador -->
  <form method="GET" action="<?= BASE_URL ?>/index.php" class="search-bar">
    <input type="hidden" name="c" value="cliente">
    <input type="hidden" name="a" value="index">
    <input type="text" name="buscar" class="form-control" style="max-width:340px"
           placeholder="&#128269; Buscar por nombre o DNI..."
           value="<?= htmlspecialchars($buscar) ?>" autofocus>
    <button type="submit" class="btn btn-primary">Buscar</button>
    <?php if($buscar): ?>
    <a href="<?= url('cliente','index') ?>" class="btn btn-ghost">Ver todos</a>
    <?php endif; ?>
  </form>

  <!-- Tabla -->
  <?php if(!empty($clientes)): ?>
  <div class="table-wrap">
  <table>
    <thead>
      <tr><th></th><th>DNI</th><th>Nombre completo</th><th>Teléfono</th><th>Email</th><th>Dirección</th><th>Fecha nac.</th></tr>
    </thead>
    <tbody>
    <?php foreach($clientes as $cl):
      $iniciales = strtoupper(substr($cl['nombre'],0,1) . substr($cl['apellido'],0,1));
      $colores   = ['#0d6e3f','#0891b2','#7c3aed','#db2777','#d97706','#059669'];
      $color     = $colores[crc32($cl['dni']) % count($colores)];
    ?>
    <tr>
      <td style="width:48px">
        <div class="avatar" style="background:<?= $color ?>20;color:<?= $color ?>"><?= $iniciales ?></div>
      </td>
      <td style="font-family:monospace;font-size:12.5px"><?= $cl['dni']??'—' ?></td>
      <td><strong><?= htmlspecialchars($cl['nombre'].' '.$cl['apellido']) ?></strong></td>
      <td><?= $cl['telefono']??'—' ?></td>
      <td style="color:var(--teal);font-size:13px"><?= $cl['email']??'—' ?></td>
      <td style="font-size:12.5px;color:var(--gray-400);max-width:180px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap"><?= htmlspecialchars($cl['direccion']??'—') ?></td>
      <td style="font-size:12.5px;color:var(--gray-400)"><?= $cl['fecha_nac'] ? date('d/m/Y', strtotime($cl['fecha_nac'])) : '—' ?></td>
    </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
  </div>
  <div style="margin-top:12px;font-size:12.5px;color:var(--gray-400)">
    <?= count($clientes) ?> cliente(s) encontrado(s)<?= $buscar ? " para \"$buscar\"" : '' ?>
  </div>

  <?php else: ?>
  <div class="empty">
    <div class="empty-icon">&#128100;</div>
    <p><?= $buscar ? 'No se encontraron clientes para "'.$buscar.'"' : 'Aún no hay clientes registrados.' ?></p>
    <button onclick="abrirModal()" class="btn btn-primary" style="margin-top:14px">+ Registrar primer cliente</button>
  </div>
  <?php endif; ?>
</div>

<!-- ── MODAL REGISTRO ── -->
<div class="modal-overlay" id="modalOverlay" onclick="cerrarSiAfuera(event)">
  <div class="modal">
    <div class="modal-header">
      <h3>Registrar Nuevo Cliente</h3>
      <button class="modal-close" onclick="cerrarModal()">&times;</button>
    </div>
    <form method="POST" action="<?= url('cliente','registrar') ?>">
      <div class="form-grid" style="margin-bottom:14px">
        <div class="form-group">
          <label>NOMBRE *</label>
          <input type="text" name="nombre" class="form-control" required placeholder="María">
        </div>
        <div class="form-group">
          <label>APELLIDO *</label>
          <input type="text" name="apellido" class="form-control" required placeholder="Quispe Huanca">
        </div>
      </div>
      <div class="form-grid" style="margin-bottom:14px">
        <div class="form-group">
          <label>DNI</label>
          <input type="text" name="dni" class="form-control" maxlength="8" placeholder="12345678">
        </div>
        <div class="form-group">
          <label>TELÉFONO</label>
          <input type="text" name="telefono" class="form-control" placeholder="987654321">
        </div>
      </div>
      <div class="form-group" style="margin-bottom:14px">
        <label>EMAIL</label>
        <input type="email" name="email" class="form-control" placeholder="correo@ejemplo.com">
      </div>
      <div class="form-grid" style="margin-bottom:14px">
        <div class="form-group">
          <label>FECHA DE NACIMIENTO</label>
          <input type="date" name="fecha_nac" class="form-control">
        </div>
        <div class="form-group">
          <label>DIRECCIÓN</label>
          <input type="text" name="direccion" class="form-control" placeholder="Av. Principal 123">
        </div>
      </div>
      <div style="display:flex;gap:10px;margin-top:6px">
        <button type="submit" class="btn btn-primary" style="flex:1">Guardar Cliente</button>
        <button type="button" onclick="cerrarModal()" class="btn btn-ghost">Cancelar</button>
      </div>
    </form>
  </div>
</div>

<script>
function abrirModal()  { document.getElementById('modalOverlay').classList.add('open'); }
function cerrarModal() { document.getElementById('modalOverlay').classList.remove('open'); }
function cerrarSiAfuera(e) { if(e.target === document.getElementById('modalOverlay')) cerrarModal(); }
document.addEventListener('keydown', e => { if(e.key === 'Escape') cerrarModal(); });
</script>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
