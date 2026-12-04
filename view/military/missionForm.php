<?php
$base = $base ?? rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
?>
<section class="py-5 bg-light">
    <div class="container" style="max-width: 800px;">
        <h2 class="h3 fw-bold mb-4"><?= htmlspecialchars($title) ?></h2>
        <?php foreach ($errors as $error) { ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php } ?>
        <form method="post" action="<?= $base ?>/misiones/new" class="card border-0 shadow-sm p-4">
            <input type="hidden" name="id" value="<?= $mission->getId() ?>">
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label">Nombre</label><input type="text" name="name" class="form-control" value="<?= htmlspecialchars($mission->getName()) ?>" required></div>
                <div class="col-md-6"><label class="form-label">Ubicación</label><input type="text" name="location" class="form-control" value="<?= htmlspecialchars($mission->getLocation()) ?>" required></div>
                <div class="col-12"><label class="form-label">Descripción</label><textarea name="description" class="form-control" rows="3" required><?= htmlspecialchars($mission->getDescription()) ?></textarea></div>
                <div class="col-md-6"><label class="form-label">Fecha de inicio</label><input type="date" name="start_date" class="form-control" value="<?= htmlspecialchars($mission->getStartDate()) ?>" required></div>
                <div class="col-md-6"><label class="form-label">Fecha de término</label><input type="date" name="end_date" class="form-control" value="<?= htmlspecialchars($mission->getEndDate()) ?>" required></div>
                <div class="col-md-6">
                    <label class="form-label">Estado</label>
                    <select name="status" class="form-select" required>
                        <option value="">Selecciona un estado</option>
                        <?php foreach (["Planificada", "En curso", "Completada", "Cancelada"] as $status) { ?>
                            <option value="<?= $status ?>" <?= $mission->getStatus() === $status ? "selected" : "" ?>><?= $status ?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Unidad asignada</label>
                    <select name="unit_id" class="form-select" required>
                        <option value="">Selecciona una unidad</option>
                        <?php foreach ($units as $unit) { ?>
                            <option value="<?= $unit->getId() ?>" <?= $mission->getUnitId() === $unit->getId() ? "selected" : "" ?>><?= htmlspecialchars($unit->getName()) ?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="col-12 d-flex gap-2"><button class="btn btn-primary">Guardar</button><a href="<?= $base ?>/misiones" class="btn btn-outline-secondary">Cancelar</a></div>
            </div>
        </form>
    </div>
</section>
