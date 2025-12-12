<?php
require_once __DIR__ . "/auth.php";
include __DIR__ . "/partials/header.php";

$productos = $mysqli->query("SELECT * FROM productos ORDER BY nombre ASC")->fetch_all(MYSQLI_ASSOC);
$movimientos = $mysqli->query("SELECT m.*, p.nombre AS producto_nombre
                               FROM inventario_movimientos m
                               LEFT JOIN productos p ON m.producto_id = p.id
                               ORDER BY m.fecha DESC
                               LIMIT 20")->fetch_all(MYSQLI_ASSOC);
?>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card card-elevated p-4 mb-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <div class="pill-section-title mb-1">Módulo Inventario</div>
                    <h4 class="fw-bold mb-0">Estado de inventario</h4>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th class="text-end">Stock</th>
                            <th class="text-end">Mínimo</th>
                            <th class="text-end">Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($productos as $p): ?>
                            <?php
                              $stock = (int)$p["stock"];
                              $min = (int)$p["stock_minimo"];
                              $low = $stock <= $min;
                            ?>
                            <tr>
                                <td><?= esc($p["nombre"]) ?></td>
                                <td class="text-end"><?= $stock ?></td>
                                <td class="text-end"><?= $min ?></td>
                                <td class="text-end">
                                    <?php if ($low): ?>
                                        <span class="badge badge-stock-low">Stock bajo</span>
                                    <?php else: ?>
                                        <span class="badge badge-stock-ok">Correcto</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($productos)): ?>
                            <tr>
                                <td colspan="4" class="text-center text-muted">No hay productos para mostrar.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card card-elevated p-4 mb-4">
            <h5 class="fw-bold mb-3">Registrar movimiento de stock</h5>
            <form method="POST" action="inventario_movimiento_guardar.php" class="row g-3">
                <div class="col-12">
                    <label class="form-label">Producto</label>
                    <select name="producto_id" class="form-select" required>
                        <option value="">Selecciona producto...</option>
                        <?php foreach ($productos as $p): ?>
                            <option value="<?= $p["id"] ?>"><?= esc($p["nombre"]) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Tipo de movimiento</label>
                    <select name="tipo" class="form-select" required>
                        <option value="entrada">Entrada (aumentar)</option>
                        <option value="salida">Salida (disminuir)</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Cantidad</label>
                    <input type="number" name="cantidad" min="1" class="form-control" required>
                </div>
                <div class="col-12">
                    <label class="form-label">Motivo</label>
                    <input type="text" name="motivo" class="form-control" placeholder="Venta, ajuste, daño, etc.">
                </div>
                <div class="col-12 mt-2">
                    <button class="btn btn-primary w-100 btn-animated">Registrar movimiento</button>
                </div>
            </form>
        </div>

        <div class="card card-elevated p-4">
            <h6 class="fw-bold mb-3">Últimos movimientos</h6>
            <div class="table-responsive" style="max-height:260px; overflow-y:auto;">
                <table class="table table-sm table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Producto</th>
                            <th>Tipo</th>
                            <th class="text-end">Cant.</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($movimientos as $m): ?>
                            <tr>
                                <td><?= esc($m["fecha"]) ?></td>
                                <td><?= esc($m["producto_nombre"]) ?></td>
                                <td><?= $m["tipo"] === "entrada" ? "Entrada" : "Salida" ?></td>
                                <td class="text-end"><?= $m["cantidad"] ?></td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($movimientos)): ?>
                            <tr>
                                <td colspan="4" class="text-center text-muted">Sin movimientos registrados aún.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . "/partials/footer.php"; ?>
