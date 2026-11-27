<footer class="text-white pt-5 pb-3" style="background: linear-gradient(135deg, #10284a 0%, #173866 100%) !important;">
    <div class="container">
        <div class="row g-4" id="contacto">
            <div class="col-lg-6">
                <section>
                    <h2 class="h4 fw-bold text-warning mb-3">Mando de Defensa de Super Tierra</h2>
                    <address class="fst-normal text-white-50">
                        <p class="mb-2">
                            <i class="fa-solid fa-earth-americas me-2 text-warning"></i>
                            Distrito de la Capital, Sector de Defensa 01
                        </p>
                        <p class="mb-2">
                            <i class="fa-solid fa-envelope me-2 text-warning"></i>
                            Canal de comunicaciones:
                            <a href="mailto:comunicaciones@super-tierra.example"
                                class="text-white text-decoration-none hover-warning">comunicaciones@super-tierra.example</a>
                        </p>
                        <p class="mb-0">
                            <i class="fa-solid fa-phone me-2 text-warning"></i>
                            Coordinación interna: <span class="text-white">Extensión 204</span>
                        </p>
                    </address>
                </section>
            </div>
            <div class="col-lg-6">
                <div class="bg-secondary bg-opacity-25 p-4 rounded border border-secondary shadow-sm">
                    <h3 class="h5 text-warning mb-3">
                        <i class="fa-solid fa-satellite-dish me-2"></i>Transmisión al Mando
                    </h3>
                    <form id="contact-form">
                        <div class="mb-2">
                            <input type="email" class="form-control form-control-sm" id="contactEmail"
                                placeholder="Correo o identificador ciudadano" required />
                        </div>
                        <div class="mb-2">
                            <textarea class="form-control form-control-sm" id="contactMessage" rows="2"
                                placeholder="Escribe tu reporte para el Mando..." required></textarea>
                        </div>
                        <button type="submit" class="btn btn-warning btn-sm fw-bold w-100">
                            Enviar transmisión
                        </button>
                    </form>
                    <div id="contact-feedback" class="mt-2 text-center small d-none"></div>
                </div>
            </div>
        </div>
        <hr class="border-secondary my-4" />
        <div class="text-center text-white-50 small">
            <p class="mb-0">
                Módulo académico de demostración · Unidad de práctica de Super Tierra
            </p>
        </div>
    </div>
</footer>

<!-- Ventana Modal de Login -->
<div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header text-white" style="background-color: #10284a;">
                <h3 class="modal-title h5 mb-0" id="loginModalLabel">
                    <i class="fa-solid fa-lock me-2"></i>Iniciar Sesión
                </h3>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Cerrar"></button>
            </div>
            <div class="modal-body p-4">
                <form id="login-form">
                    <div class="mb-3">
                        <label for="userType" class="form-label fw-semibold">Tipo de Portal</label>
                        <select class="form-select" id="userType">
                            <option value="Estudiantes">Portal Estudiantes</option>
                            <option value="Docentes">Portal Docentes</option>
                            <option value="Administrativo">Administrativo</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="username" class="form-label fw-semibold">Matrícula / Correo</label>
                        <input type="text" class="form-control" id="username" placeholder="Usuario o correo" required />
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label fw-semibold">Contraseña</label>
                        <input type="password" class="form-control" id="password" required />
                    </div>
                    <button type="submit" class="btn text-dark w-100 fw-bold" style="background-color: #f5df38;">
                        Acceder
                    </button>
                </form>
                <div id="login-alert" class="mt-3"></div>
            </div>
        </div>
    </div>
</div>