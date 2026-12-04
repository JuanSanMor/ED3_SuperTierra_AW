<?php
$base = $base ?? rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
?>
<section class="py-5 bg-light">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <span class="badge bg-danger mb-2">Acceso restringido</span>
                <h2 class="h3 fw-bold mb-1">Personal militar</h2>
                <p class="text-muted mb-0">Registro del personal y su unidad asignada.</p>
            </div>
            <a href="<?= $base ?>/personal/new" class="btn btn-primary">Registrar personal</a>
        </div>
        <?php foreach ($errors as $error) { ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php } ?>
        <div class="table-responsive bg-white rounded shadow-sm">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr><th>Nombre</th><th>Rango</th><th>Especialidad</th><th>Estado</th><th>Unidad</th><th>Acciones</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($personnelList as $personnel) {
                        $unitName = "";
                        foreach ($units as $unit) {
                            if ($unit->getId() === $personnel->getUnitId()) {
                                $unitName = $unit->getName();
                                break;
                            }
                        }
                    ?>
                        <tr>
                            <td><?= htmlspecialchars($personnel->getName()) ?></td>
                            <td><?= htmlspecialchars($personnel->getRank()) ?></td>
                            <td><?= htmlspecialchars($personnel->getSpecialty()) ?></td>
                            <td><?= htmlspecialchars($personnel->getStatus()) ?></td>
                            <td><?= htmlspecialchars($unitName) ?></td>
                            <td>
                                <div class="d-flex gap-2">
                                    <form method="post" action="<?= $base ?>/personal/edit">
                                        <input type="hidden" name="id" value="<?= $personnel->getId() ?>">
                                        <button class="btn btn-outline-warning btn-sm">Editar</button>
                                    </form>
                                    <form method="post" action="<?= $base ?>/personal/delete" onsubmit="return confirm('¿Eliminar este registro?');">
                                        <input type="hidden" name="id" value="<?= $personnel->getId() ?>">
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
