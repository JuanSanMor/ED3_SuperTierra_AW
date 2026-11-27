<?php
$base = $base ?? rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
?>
<section class="py-5 bg-light">
    <div class="container" style="max-width: 800px;">
        <h2 class="h3 fw-bold mb-4"><?= htmlspecialchars($title) ?></h2>
        <?php foreach ($errors as $error) { ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php } ?>
        <form method="post" action="<?= $base ?>/unidades/new" class="card border-0 shadow-sm p-4">
            <input type="hidden" name="id" value="<?= $unit->getId() ?>">
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label">Nombre</label><input type="text" name="name" class="form-control" value="<?= htmlspecialchars($unit->getName()) ?>" required></div>
                <div class="col-md-6"><label class="form-label">Ubicación</label><input type="text" name="location" class="form-control" value="<?= htmlspecialchars($unit->getLocation()) ?>" required></div>
                <div class="col-md-6"><label class="form-label">Tipo</label><input type="text" name="type" class="form-control" value="<?= htmlspecialchars($unit->getType()) ?>" placeholder="Infantería, Artillería..."></div>
                <div class="col-md-6"><label class="form-label">Estado</label><select name="status" class="form-select"><option>Operativa</option><option <?= $unit->getStatus() === "En mantenimiento" ? "selected" : "" ?>>En mantenimiento</option><option <?= $unit->getStatus() === "Reserva" ? "selected" : "" ?>>Reserva</option></select></div>
                <div class="col-12"><label class="form-label">Descripción</label><textarea name="description" class="form-control" rows="3"><?= htmlspecialchars($unit->getDescription()) ?></textarea></div>
                <div class="col-12 d-flex gap-2"><button class="btn btn-primary">Guardar</button><a href="<?= $base ?>/unidades" class="btn btn-outline-secondary">Cancelar</a></div>
            </div>
        </form>
    </div>
</section>
