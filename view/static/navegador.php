<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$base = $base ?? "/proyectoUpemor";
?>
<!-- Navegación Principal -->
<nav class="navbar navbar-expand-lg navbar-dark shadow-sm sticky-top"
     style="background-color: #1e4b86 !important;"
     aria-label="Navegación Principal">

    <div class="container">

        <h2 class="visually-hidden">
            Navegación Principal
        </h2>

        <a class="navbar-brand d-lg-none fw-bold text-white"
           href="<?= $base ?>/">
            UPEMOR
        </a>

        <button class="navbar-toggler border-white"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarMain"
                aria-controls="navbarMain"
                aria-expanded="false"
                aria-label="Alternar navegación">

            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMain">

            <ul class="navbar-nav me-auto mb-2 mb-lg-0 w-100 justify-content-around fw-semibold">

                <li class="nav-item">
                    <a class="nav-link text-white px-3"
                       href="<?= $base ?>/">
                        <i class="fa-solid fa-house text-warning me-1"></i>
                        Inicio
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link text-white px-3"
                       href="<?= $base ?>/metricas">
                        <i class="fa-solid fa-building text-warning me-1"></i>
                        Institución
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link text-white px-3"
                       href="<?= $base ?>/ofertaAcademica/main">
                        <i class="fa-solid fa-graduation-cap text-warning me-1"></i>
                        Oferta Académica
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link text-white px-3"
                       href="<?= $base ?>/admisiones">
                        <i class="fa-solid fa-file-pen text-warning me-1"></i>
                        Admisiones
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link text-white px-3"
                       href="<?= $base ?>/#contacto">
                        <i class="fa-solid fa-envelope text-warning me-1"></i>
                        Contacto
                    </a>
                </li>

                <?php if (isset($_SESSION["login"])) { ?>

                    <li class="nav-item">
                        <a class="nav-link text-white px-3"
                           href="<?= $base ?>/user/main">
                            <i class="fa-solid fa-users text-warning me-1"></i>
                            Usuarios
                        </a>
                    </li>

                <?php } ?>

            </ul>

        </div>
    </div>
</nav>
