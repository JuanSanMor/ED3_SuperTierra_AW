<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$base = $base ?? "/proyectoUpemor";
$requestPath = parse_url($_SERVER["REQUEST_URI"] ?? "/", PHP_URL_PATH) ?: "/";
$basePath = rtrim($base, "/");
if ($basePath !== "" && strpos($requestPath, $basePath) === 0) {
    $requestPath = substr($requestPath, strlen($basePath));
}
$currentRoute = trim($requestPath, "/");
$activePage = "";
if ($currentRoute === "" || $currentRoute === "inicio") {
    $activePage = "inicio";
} elseif (strpos($currentRoute, "unidades") === 0) {
    $activePage = "unidades";
} elseif (strpos($currentRoute, "armamento") === 0) {
    $activePage = "armamento";
} elseif (strpos($currentRoute, "misiones") === 0) {
    $activePage = "misiones";
} elseif (strpos($currentRoute, "personal") === 0) {
    $activePage = "personal";
} elseif (strpos($currentRoute, "user/") === 0) {
    $activePage = "usuarios";
}
?>
<!-- Navegación Principal -->
<nav class="navbar navbar-expand-lg navbar-dark sticky-top shadow-sm" style="background: linear-gradient(90deg, #173866 0%, #1e4b86 55%, #173866 100%) !important;" aria-label="Navegación Principal">
    <div class="container">
        <h2 class="visually-hidden">Navegación Principal</h2>
        <a class="navbar-brand d-lg-none fw-bold" href="<?= $base ?>/">COMANDO MILITAR</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain"
            aria-controls="navbarMain" aria-expanded="false" aria-label="Alternar navegación">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 w-100 justify-content-around fw-semibold">
                <li class="nav-item"><a class="nav-link <?= $activePage === "inicio" ? "active" : "" ?>" href="<?= $base ?>/"><i class="fa-solid fa-house me-1"></i> Inicio</a></li>
                <li class="nav-item"><a class="nav-link <?= $activePage === "unidades" ? "active" : "" ?>" href="<?= $base ?>/unidades"><i class="fa-solid fa-shield-halved me-1"></i> Unidades</a></li>
                <?php if (isset($_SESSION["login"])) { ?>
                    <li class="nav-item"><a class="nav-link <?= $activePage === "armamento" ? "active" : "" ?>" href="<?= $base ?>/armamento"><i class="fa-solid fa-crosshairs me-1"></i> Armamento</a></li>
                    <li class="nav-item"><a class="nav-link <?= $activePage === "misiones" ? "active" : "" ?>" href="<?= $base ?>/misiones"><i class="fa-solid fa-bullseye me-1"></i> Misiones</a></li>
                    <li class="nav-item"><a class="nav-link <?= $activePage === "personal" ? "active" : "" ?>" href="<?= $base ?>/personal"><i class="fa-solid fa-people-group me-1"></i> Personal</a></li>
                <?php } ?>
                <li class="nav-item"><a class="nav-link" href="<?= $base ?>/#institucion"><i class="fa-solid fa-landmark me-1"></i> Institución</a></li>
                <?php if (isset($_SESSION["login"])) { ?>
                    <li class="nav-item"><a class="nav-link <?= $activePage === "usuarios" ? "active" : "" ?>" href="<?= $base ?>/user/main"><i class="fa-solid fa-users me-1"></i> Usuarios</a></li>
                <?php } ?>
            </ul>
        </div>
    </div>
</nav>