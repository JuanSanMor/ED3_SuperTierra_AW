<?php
$base = $base ?? rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
?>
<section class="py-5 bg-light">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <span class="badge bg-danger mb-2">Acceso restringido</span>
                <h2 class="h3 fw-bold mb-1">Misiones</h2>
                <p class="text-muted mb-0">Registro de operaciones y unidades asignadas.</p>
            </div>
            <a href="<?= $base ?>/misiones/new" class="btn btn-primary">Registrar misión</a>
        </div>
        <?php foreach ($errors as $error) { ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php } ?>
        <div class="table-responsive bg-white rounded shadow-sm">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr><th>Misión</th><th>Ubicación</th><th>Fechas</th><th>Estado</th><th>Unidad</th><th>Acciones</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($missions as $mission) {
                        $unitName = "";
                        foreach ($units as $unit) {
                            if ($unit->getId() === $mission->getUnitId()) {
                                $unitName = $unit->getName();
                                break;
                            }
                        }
                    ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($mission->getName()) ?></strong><br><span class="text-muted small"><?= htmlspecialchars($mission->getDescription()) ?></span></td>
                            <td><?= htmlspecialchars($mission->getLocation()) ?></td>
                            <td><?= htmlspecialchars($mission->getStartDate()) ?> – <?= htmlspecialchars($mission->getEndDate()) ?></td>
                            <td><?= htmlspecialchars($mission->getStatus()) ?></td>
                            <td><?= htmlspecialchars($unitName) ?></td>
                            <td>
                                <div class="d-flex gap-2">
                                    <form method="post" action="<?= $base ?>/misiones/edit">
                                        <input type="hidden" name="id" value="<?= $mission->getId() ?>">
                                        <button class="btn btn-outline-warning btn-sm">Editar</button>
                                    </form>
                                    <form method="post" action="<?= $base ?>/misiones/delete" onsubmit="return confirm('¿Eliminar esta misión?');">
                                        <input type="hidden" name="id" value="<?= $mission->getId() ?>">
                                        <button class="btn btn-outline-danger btn-sm">Eliminar</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</section>
