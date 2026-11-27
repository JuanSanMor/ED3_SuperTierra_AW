<?php
$base = $base ?? rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
?>
<section class="py-5 bg-light">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div><span class="badge bg-danger mb-2">Acceso restringido</span><h2 class="h3 fw-bold mb-1">Inventario de armamento</h2><p class="text-muted mb-0">Administración autorizada de equipos y cantidades.</p></div>
            <a href="<?= $base ?>/armamento/new" class="btn btn-primary"><i class="fa-solid fa-plus me-2"></i>Registrar armamento</a>
        </div>
        <?php foreach ($errors as $error) { ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php } ?>
        <div class="table-responsive bg-white rounded shadow-sm">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark"><tr><th>Equipo</th><th>Calibre</th><th>Cantidad</th><th>Estado</th><th>Unidad asignada</th><th>Acciones</th></tr></thead>
                <tbody>
                <?php foreach ($items as $item) {
                    $unitName = "Sin asignar";
                    foreach ($units as $unit) { if ($unit->getId() === $item->getUnitId()) { $unitName = $unit->getName(); break; } }
                ?>
                    <tr><td class="fw-bold"><?= htmlspecialchars($item->getName()) ?></td><td><?= htmlspecialchars($item->getCaliber()) ?></td><td><?= $item->getQuantity() ?></td><td><span class="badge <?= $item->getStatus() === "Disponible" ? "bg-success" : "bg-warning text-dark" ?>"><?= htmlspecialchars($item->getStatus()) ?></span></td><td><?= htmlspecialchars($unitName) ?></td>
                        <td><div class="d-flex gap-2"><form method="post" action="<?= $base ?>/armamento/edit"><input type="hidden" name="id" value="<?= $item->getId() ?>"><button class="btn btn-outline-warning btn-sm">Editar</button></form><form method="post" action="<?= $base ?>/armamento/delete" onsubmit="return confirm('¿Eliminar este registro?');"><input type="hidden" name="id" value="<?= $item->getId() ?>"><button class="btn btn-outline-danger btn-sm">Eliminar</button></form></div></td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</section>
