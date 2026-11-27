<?php
$base = $base ?? rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
?>
<section class="py-5 bg-light">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <span class="badge text-dark mb-2" style="background-color: #f5df38;">Catálogo público</span>
                <h2 class="h3 fw-bold mb-1">Unidades militares</h2>
                <p class="text-muted mb-0">Información general de despliegue y estado operativo.</p>
            </div>
            <?php if (isset($_SESSION["login"])) { ?>
                <a href="<?= $base ?>/unidades/new" class="btn btn-primary"><i class="fa-solid fa-plus me-2"></i>Registrar unidad</a>
            <?php } ?>
        </div>
        <?php foreach ($errors as $error) { ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php } ?>
        <div class="row g-4">
            <?php foreach ($units as $unit) { ?>
                <div class="col-md-4">
                    <article class="card h-100 border-0 shadow-sm">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between">
                                <i class="fa-solid fa-shield-halved text-primary fs-3"></i>
                                <span class="badge <?= $unit->getStatus() === "Operativa" ? "bg-primary" : "bg-secondary" ?>"><?= htmlspecialchars($unit->getStatus()) ?></span>
                            </div>
                            <h3 class="h5 fw-bold mt-3"><?= htmlspecialchars($unit->getName()) ?></h3>
                            <p class="mb-1"><strong>Tipo:</strong> <?= htmlspecialchars($unit->getType()) ?></p>
                            <p class="mb-2"><strong>Ubicación:</strong> <?= htmlspecialchars($unit->getLocation()) ?></p>
                            <p class="text-muted small"><?= htmlspecialchars($unit->getDescription()) ?></p>
                            <?php if (isset($_SESSION["login"])) { ?>
                                <div class="d-flex gap-2">
                                    <form method="post" action="<?= $base ?>/unidades/edit">
                                        <input type="hidden" name="id" value="<?= $unit->getId() ?>">
                                        <button class="btn btn-outline-warning btn-sm">Editar</button>
                                    </form>
                                    <form method="post" action="<?= $base ?>/unidades/delete" onsubmit="return confirm('¿Eliminar esta unidad?');">
                                        <input type="hidden" name="id" value="<?= $unit->getId() ?>">
                                        <button class="btn btn-outline-danger btn-sm">Eliminar</button>
                                    </form>
                                </div>
                            <?php } ?>
                        </div>
                    </article>
                </div>
            <?php } ?>
        </div>
    </div>
</section>
