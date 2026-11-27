<?php
$base = $base ?? rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
?>
<section class="py-5 bg-light">
    <div class="container" style="max-width: 800px;">
        <h2 class="h3 fw-bold mb-4"><?= htmlspecialchars($title) ?></h2>
        <?php foreach ($errors as $error) { ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php } ?>
        <form method="post" action="<?= $base ?>/armamento/new" class="card border-0 shadow-sm p-4">
            <input type="hidden" name="id" value="<?= $item->getId() ?>">
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label">Nombre del equipo</label><input type="text" name="name" class="form-control" value="<?= htmlspecialchars($item->getName()) ?>" required></div>
                <div class="col-md-6"><label class="form-label">Calibre / Modelo</label><input type="text" name="caliber" class="form-control" value="<?= htmlspecialchars($item->getCaliber()) ?>" required></div>
                <div class="col-md-4"><label class="form-label">Cantidad</label><input type="number" name="quantity" class="form-control" min="0" value="<?= $item->getQuantity() ?>" required></div>
                <div class="col-md-4"><label class="form-label">Estado</label><select name="status" class="form-select"><option>Disponible</option><option <?= $item->getStatus() === "Asignado" ? "selected" : "" ?>>Asignado</option><option <?= $item->getStatus() === "En mantenimiento" ? "selected" : "" ?>>En mantenimiento</option></select></div>
                <div class="col-md-4"><label class="form-label">Unidad</label><select name="unit_id" class="form-select" required><option value="0">Sin asignar</option><?php foreach ($units as $unit) { ?><option value="<?= $unit->getId() ?>" <?= $item->getUnitId() === $unit->getId() ? "selected" : "" ?>><?= htmlspecialchars($unit->getName()) ?></option><?php } ?></select></div>
                <div class="col-12 d-flex gap-2"><button class="btn btn-primary">Guardar</button><a href="<?= $base ?>/armamento" class="btn btn-outline-secondary">Cancelar</a></div>
            </div>
        </form>
    </div>
</section>
