<?php
require_once __DIR__ . "/auth.php";
include __DIR__ . "/partials/header.php";

$sql = "SELECT c.*, p.nombre AS proveedor_nombre
        FROM compras c
        LEFT JOIN proveedores p ON c.proveedor_id = p.id
        ORDER BY c.fecha DESC";
$compras = $mysqli->query($sql)->fetch_all(MYSQLI_ASSOC);
?>

<div class="card card-elevated p-4 mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <div class="pill-section-title mb-1">Módulo Compras</div>
            <h4 class="fw-bold mb-0">Historial de compras</h4>
        </div>
        <a href="compra_form.php" class="btn btn-primary btn-animated">+ Nueva compra</a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Proveedor</th>
                    <th>Fecha</th>
                    <th class="text-end">Total (S/)</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($compras as $c): ?>
                    <tr>
                        <td><?= $c["id"] ?></td>
                        <td><?= esc($c["proveedor_nombre"]) ?></td>
                        <td><?= esc($c["fecha"]) ?></td>
                        <td class="text-end"><?= number_format($c["total"], 2) ?></td>
                        <td class="text-end">
                            <a href="compra_detalle.php?id=<?= $c["id"] ?>" class="btn btn-sm btn-outline-secondary btn-animated">Ver detalle</a>
                            <a href="compra_eliminar.php?id=<?= $c["id"] ?>"
                               class="btn btn-sm btn-outline-danger btn-animated"
                               onclick="return confirm('¿Eliminar compra completa? Esta acción no se puede deshacer.');">
                               Eliminar
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($compras)): ?>
                    <tr>
                        <td colspan="5" class="text-center text-muted">No hay compras registradas.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . "/partials/footer.php"; ?>
