<?php require_once __DIR__ . '/../layout/header.php'; ?>
<div class="card">
  <div class="card-title">Clientes Registrados</div>
  <form method="GET" action="<?= BASE_URL ?>/index.php" class="search-bar">
    <input type="hidden" name="c" value="cliente">
    <input type="hidden" name="a" value="index">
    <input type="text" name="buscar" class="form-control" style="max-width:320px" placeholder="Buscar por nombre o DNI..." value="<?= htmlspecialchars($buscar) ?>">
    <button type="submit" class="btn btn-primary">Buscar</button>
  </form>
  <?php if(!empty($clientes)): ?>
  <div class="table-wrap"><table>
    <thead><tr><th>DNI</th><th>Nombre completo</th><th>Teléfono</th><th>Email</th></tr></thead>
    <tbody>
    <?php foreach($clientes as $cl): ?>
    <tr>
      <td style="font-family:monospace"><?= $cl['dni']??'—' ?></td>
      <td style="font-weight:600"><?= htmlspecialchars($cl['nombre'].' '.$cl['apellido']) ?></td>
      <td><?= $cl['telefono']??'—' ?></td>
      <td style="color:var(--teal)"><?= $cl['email']??'—' ?></td>
    </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
  <?php else: ?>
  <div class="empty"><div class="empty-icon">&#128100;</div><p>Ingresa un término para buscar clientes.</p></div>
  <?php endif; ?>
</div>
<?php require_once __DIR__ . '/../layout/footer.php'; ?>
