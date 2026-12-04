<?php
$base = $base ?? rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
?>
<section class="py-5 bg-light">
    <div class="container" style="max-width: 800px;">
        <h2 class="h3 fw-bold mb-4"><?= htmlspecialchars($title) ?></h2>
        <?php foreach ($errors as $error) { ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php } ?>
        <form method="post" action="<?= $base ?>/personal/new" class="card border-0 shadow-sm p-4">
            <input type="hidden" name="id" value="<?= $personnel->getId() ?>">
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label">Nombre</label><input type="text" name="name" class="form-control" value="<?= htmlspecialchars($personnel->getName()) ?>" required></div>
                <div class="col-md-6"><label class="form-label">Rango</label><input type="text" name="rank" class="form-control" value="<?= htmlspecialchars($personnel->getRank()) ?>" required></div>
                <div class="col-md-6"><label class="form-label">Especialidad</label><input type="text" name="specialty" class="form-control" value="<?= htmlspecialchars($personnel->getSpecialty()) ?>" required></div>
                <div class="col-md-6">
                    <label class="form-label">Estado</label>
                    <select name="status" class="form-select" required>
                        <option value="">Selecciona un estado</option>
                        <?php foreach (["Activo", "En misión", "Inactivo"] as $status) { ?>
                            <option value="<?= $status ?>" <?= $personnel->getStatus() === $status ? "selected" : "" ?>><?= $status ?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label">Unidad asignada</label>
                    <select name="unit_id" class="form-select" required>
                        <option value="">Selecciona una unidad</option>
                        <?php foreach ($units as $unit) { ?>
                            <option value="<?= $unit->getId() ?>" <?= $personnel->getUnitId() === $unit->getId() ? "selected" : "" ?>><?= htmlspecialchars($unit->getName()) ?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="col-12 d-flex gap-2"><button class="btn btn-primary">Guardar</button><a href="<?= $base ?>/personal" class="btn btn-outline-secondary">Cancelar</a></div>
            </div>
        </form>
    </div>
</section>
