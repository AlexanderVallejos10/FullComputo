<?php require_once __DIR__ . "/auth.php"; ?>
<?php include __DIR__ . "/partials/header.php"; ?>

<div class="row g-4">
    <div class="col-12">
        <div class="card card-elevated p-4">
            <h5 class="fw-bold mb-1">Hola, <?= esc(isset($_SESSION["nombre"]) ? $_SESSION["nombre"] : (isset($_SESSION["username"]) ? $_SESSION["username"] : "Usuario")) ?> 👋</h5>
            <p class="text-muted mb-0">Selecciona un módulo para comenzar a gestionar tu sistema.</p>
        </div>
    </div>

    <div class="col-md-6 col-lg-3">
        <a href="clientes.php" class="text-decoration-none text-dark">
            <div class="card card-elevated p-3 h-100">
                <div class="d-flex align-items-center">
                    <div class="me-3 fs-2">👥</div>
                    <div>
                        <h6 class="fw-bold mb-1">Módulo Clientes</h6>
                        <p class="text-muted small mb-0">Registra y gestiona tus clientes.</p>
                    </div>
                </div>
            </div>
        </a>
    </div>

    <div class="col-md-6 col-lg-3">
        <a href="productos.php" class="text-decoration-none text-dark">
            <div class="card card-elevated p-3 h-100">
                <div class="d-flex align-items-center">
                    <div class="me-3 fs-2">📦</div>
                    <div>
                        <h6 class="fw-bold mb-1">Módulo Productos</h6>
                        <p class="text-muted small mb-0">Controla tu catálogo y precios.</p>
                    </div>
                </div>
            </div>
        </a>
    </div>

    <div class="col-md-6 col-lg-3">
        <a href="compras.php" class="text-decoration-none text-dark">
            <div class="card card-elevated p-3 h-100">
                <div class="d-flex align-items-center">
                    <div class="me-3 fs-2">🧾</div>
                    <div>
                        <h6 class="fw-bold mb-1">Módulo Compras</h6>
                        <p class="text-muted small mb-0">Registra e informa tus compras.</p>
                    </div>
                </div>
            </div>
        </a>
    </div>

    <div class="col-md-6 col-lg-3">
        <a href="inventario.php" class="text-decoration-none text-dark">
            <div class="card card-elevated p-3 h-100">
                <div class="d-flex align-items-center">
                    <div class="me-3 fs-2">📊</div>
                    <div>
                        <h6 class="fw-bold mb-1">Módulo Inventario</h6>
                        <p class="text-muted small mb-0">Controla stocks y alertas.</p>
                    </div>
                </div>
            </div>
        </a>
    </div>
</div>

<?php include __DIR__ . "/partials/footer.php"; ?>
