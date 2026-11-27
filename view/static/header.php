<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$base = $base ?? "/proyectoUpemor";
?>
<header class="bg-dark text-white py-3 border-bottom border-warning border-3" style="background: linear-gradient(90deg, #15345c 0%, #0d1f38 100%) !important;">
    <div class="container d-flex flex-wrap justify-content-between align-items-center">
        <div class="d-flex align-items-center gap-3">
            <a href="<?= $base ?>/" class="d-inline-flex rounded" aria-label="Ir al inicio">
                <img
                    src="<?= $base ?>/resources/imagenes/FlagSuperEarth.jpg"
                    alt="Bandera de la Super Tierra"
                    class="logo-img rounded shadow-sm"
                    style="height: 56px; width: 84px; object-fit: cover;"
                />
            </a>
            <h1 class="h4 mb-0 fw-bold text-light">
                Comando de Defensa de la Super Tierra
            </h1>
        </div>
        <nav aria-label="Portales institucionales">
            <ul class="nav">
                <?php if (isset($_SESSION["login"])) { ?>
                    <li class="nav-item">
                        <span class="nav-link text-white-50 px-2">
                            <i class="fa-solid fa-user me-1"></i><?= htmlspecialchars($_SESSION["userName"] ?? "") ?>
                        </span>
                    </li>
                    <li class="nav-item">
                        <a href="<?= $base ?>/user/logout" class="nav-link text-white-50 px-2 hover-light">
                            <i class="fa-solid fa-right-from-bracket me-1"></i> Cerrar sesión
                        </a>
                    </li>
                <?php } else { ?>
                    <li class="nav-item">
                        <a href="<?= $base ?>/user/login" class="nav-link text-white-50 px-2 hover-light">
                            <i class="fa-solid fa-right-to-bracket me-1"></i> Iniciar sesión
                        </a>
                    </li>
                <?php } ?>
            </ul>
        </nav>
    </div>
</header>