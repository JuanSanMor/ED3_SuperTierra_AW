<?php
$base = $base ?? rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
?>
<section class="hero-section text-white py-5 position-relative overflow-hidden" style="background: linear-gradient(135deg, #1e4b86 0%, #10284a 100%) !important;">
    <div class="container py-5 position-relative z-1">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <span class="badge bg-warning text-dark mb-3 px-3 py-2">Sistema de registro militar</span>
                <h2 class="hero-title display-4 fw-bold mb-3">Control de la Super tierra</h2>
                <p class="lead mb-4">Coordina las unidades de defensa de Super Tierra y mantén sus recursos listos para proteger a la humanidad.</p>
                <div class="d-flex gap-3 flex-wrap">
                    <a href="<?= $base ?>/unidades" class="btn btn-warning btn-lg fw-bold">Consultar unidades</a>
                    <?php if (isset($_SESSION["login"])) { ?>
                        <a href="<?= $base ?>/armamento" class="btn btn-outline-light btn-lg">Administrar armamento</a>
                    <?php } ?>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="card border-0 shadow-lg text-dark">
                    <div class="card-body p-4">
                        <h3 class="h5 fw-bold mb-3"><i class="fa-solid fa-circle-info text-primary me-2"></i>Datos del proyecto</h3>
                        <ul class="list-unstyled mb-0">
                            <li class="mb-2"><strong>Institución:</strong> UPEMOR</li>
                            <li class="mb-2"><strong>Carrera:</strong> Ingeniería en Tecnologías de la Información e Innovación Digital</li>
                            <li class="mb-2"><strong>Asignatura:</strong> Aplicaciones Web</li>
                            <li class="mb-2">
                                <strong>Integrantes:</strong>
                                <div class="mt-2">Sánchez Moreno Juan Antonio</div>
                                <div class="mt-2">Rodriguez Abonce Diego</div>
                            </li>
                            <li>
                                <strong>Repositorio:</strong>
                                <a href="https://github.com/JuanSanMor/ED3_SuperTierra_AW"
                                    target="_blank" rel="noopener noreferrer">ED3_SuperTierra_AW</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="institucion" class="py-5 bg-light">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4"><div class="card h-100 border-0 shadow-sm p-4"><i class="fa-solid fa-shield-halved text-primary fs-2 mb-3"></i><h3 class="h5">Unidades</h3><p class="text-muted mb-0">Consulta pública de unidades, ubicación y estado operativo.</p></div></div>
            <div class="col-md-4"><div class="card h-100 border-0 shadow-sm p-4"><i class="fa-solid fa-crosshairs text-primary fs-2 mb-3"></i><h3 class="h5">Armamento</h3><p class="text-muted mb-0">Sección restringida para operaciones CRUD del inventario.</p></div></div>
            <div class="col-md-4"><div class="card h-100 border-0 shadow-sm p-4"><i class="fa-solid fa-lock text-primary fs-2 mb-3"></i><h3 class="h5">Acceso seguro</h3><p class="text-muted mb-0">Autenticación por correo y contraseña cifrada.</p></div></div>
        </div>
    </div>
</section>
