<?php
// views/clientes/form.php
$tituloPagina = 'Nuevo cliente';
require_once ROOT_PATH . '/models/AlertaModel.php';
require_once ROOT_PATH . '/views/layout/header.php';
?>
<?php if ($error ?? null): ?>
<div class="alert alert-danger"><?= limpiar($error) ?></div>
<?php endif; ?>
<div class="card" style="max-width:500px">
    <div class="card-header bg-white py-3">
        <h6 class="mb-0 fw-semibold"><i class="bi bi-person-plus me-2 text-primary"></i>Registrar cliente</h6>
    </div>
    <div class="card-body">
        <form method="POST">
            <div class="row g-3">
                <div class="col-6">
                    <label class="form-label fw-semibold">Nombre *</label>
                    <input type="text" name="nombre" class="form-control" required>
                </div>
                <div class="col-6">
                    <label class="form-label fw-semibold">Apellido</label>
                    <input type="text" name="apellido" class="form-control">
                </div>
                <div class="col-6">
                    <label class="form-label fw-semibold">DNI</label>
                    <input type="text" name="dni" class="form-control" maxlength="15">
                </div>
                <div class="col-6">
                    <label class="form-label fw-semibold">Teléfono</label>
                    <input type="text" name="telefono" class="form-control">
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Email</label>
                    <input type="email" name="email" class="form-control">
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Dirección</label>
                    <input type="text" name="direccion" class="form-control">
                </div>
                <div class="col-12 d-flex gap-2">
                    <button type="submit" class="btn btn-primary"><i class="bi bi-floppy me-1"></i>Guardar</button>
                    <a href="<?= BASE_URL ?>/clientes" class="btn btn-outline-secondary">Cancelar</a>
                </div>
            </div>
        </form>
    </div>
</div>
<?php require_once ROOT_PATH . '/views/layout/footer.php'; ?>
