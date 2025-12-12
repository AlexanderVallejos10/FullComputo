<?php
require_once __DIR__ . "/auth.php";
$id = intval($_GET["id"] ?? 0);

$stmt = $mysqli->prepare("SELECT c.*, p.nombre AS proveedor_nombre 
                          FROM compras c
                          LEFT JOIN proveedores p ON c.proveedor_id = p.id
                          WHERE c.id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();
$compra = $res->fetch_assoc();
$stmt->close();

if (!$compra) {
    header("Location: compras.php");
    exit;
}

$stmt = $mysqli->prepare("SELECT d.*, pr.nombre AS producto_nombre 
                          FROM compra_detalles d
                          LEFT JOIN productos pr ON d.producto_id = pr.id
                          WHERE d.compra_id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$detalles = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

include __DIR__ . "/partials/header.php";
?>

<div class="card card-elevated p-4 mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <div class="pill-section-title mb-1">Módulo Compras</div>
            <h4 class="fw-bold mb-0">Detalle de compra #<?= $compra["id"] ?></h4>
        </div>
        <a href="compras.php" class="btn btn-outline-secondary btn-animated">Volver</a>
    </div>

    <div class="row mb-3">
        <div class="col-md-4">
            <label class="form-label text-muted">Proveedor</label>
            <div class="fw-semibold"><?= esc($compra["proveedor_nombre"]) ?></div>
        </div>
        <div class="col-md-4">
            <label class="form-label text-muted">Fecha</label>
            <div><?= esc($compra["fecha"]) ?></div>
        </div>
        <div class="col-md-4 text-end">
            <label class="form-label text-muted">Total compra</label>
            <div class="fs-4 fw-bold">S/ <?= number_format($compra["total"], 2) ?></div>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Producto</th>
                    <th class="text-end">Cantidad</th>
                    <th class="text-end">Precio unit. (S/)</th>
                    <th class="text-end">Subtotal (S/)</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($detalles as $d): ?>
                    <tr>
                        <td><?= esc($d["producto_nombre"]) ?></td>
                        <td class="text-end"><?= $d["cantidad"] ?></td>
                        <td class="text-end"><?= number_format($d["precio_unitario"], 2) ?></td>
                        <td class="text-end"><?= number_format($d["subtotal"], 2) ?></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($detalles)): ?>
                    <tr>
                        <td colspan="4" class="text-center text-muted">No hay detalle registrado.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . "/partials/footer.php"; ?>
