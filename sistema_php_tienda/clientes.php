<?php
require_once __DIR__ . "/auth.php";
include __DIR__ . "/partials/header.php";

$q = trim($_GET["q"] ?? "");
if ($q !== "") {
    $like = "%" . $q . "%";
    $stmt = $mysqli->prepare("SELECT * FROM clientes WHERE dni LIKE ? OR nombre LIKE ? ORDER BY fecha_registro DESC");
    $stmt->bind_param("ss", $like, $like);
} else {
    $stmt = $mysqli->prepare("SELECT * FROM clientes ORDER BY fecha_registro DESC");
}
$stmt->execute();
$clientes = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>

<div class="card card-elevated p-4 mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <div class="pill-section-title mb-1">Módulo Clientes</div>
            <h4 class="fw-bold mb-0">Gestión de clientes</h4>
        </div>
        <a href="cliente_form.php" class="btn btn-primary btn-animated">+ Nuevo cliente</a>
    </div>

    <div class="row mb-3">
        <div class="col-md-6">
            <input type="text" class="form-control search-input" placeholder="Buscar por DNI o nombre..."
                   data-table-filter="#tabla-clientes">
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle" id="tabla-clientes">
            <thead>
                <tr>
                    <th>DNI</th>
                    <th>Nombre</th>
                    <th>Teléfono</th>
                    <th>Dirección</th>
                    <th>Email</th>
                    <th>Registro</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($clientes as $c): ?>
                    <tr>
                        <td><?= esc($c["dni"]) ?></td>
                        <td><?= esc($c["nombre"]) ?></td>
                        <td><?= esc($c["telefono"]) ?></td>
                        <td><?= esc($c["direccion"]) ?></td>
                        <td><?= esc($c["email"]) ?></td>
                        <td><?= esc($c["fecha_registro"]) ?></td>
                        <td class="text-end">
                            <a href="cliente_form.php?id=<?= $c["id"] ?>" class="btn btn-sm btn-outline-primary btn-animated">Editar</a>
                            <a href="cliente_eliminar.php?id=<?= $c["id"] ?>"
                               class="btn btn-sm btn-outline-danger btn-animated"
                               onclick="return confirm('¿Eliminar cliente seleccionado?');">
                               Eliminar
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($clientes)): ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted">No hay clientes registrados aún.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . "/partials/footer.php"; ?>
