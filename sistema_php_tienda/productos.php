<?php
require_once __DIR__ . "/auth.php";
include __DIR__ . "/partials/header.php";

$stmt = $mysqli->prepare("SELECT * FROM productos ORDER BY nombre ASC");
$stmt->execute();
$productos = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>

<div class="card card-elevated p-4 mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <div class="pill-section-title mb-1">Módulo Productos</div>
            <h4 class="fw-bold mb-0">Catálogo de productos</h4>
        </div>
        <a href="producto_form.php" class="btn btn-primary btn-animated">+ Nuevo producto</a>
    </div>

    <div class="row mb-3">
        <div class="col-md-6">
            <input type="text" class="form-control search-input" placeholder="Buscar producto por nombre o categoría..."
                   data-table-filter="#tabla-productos">
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle" id="tabla-productos">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Categoría</th>
                    <th class="text-end">Precio (S/)</th>
                    <th class="text-end">Stock</th>
                    <th class="text-end">Mínimo</th>
                    <th class="text-end">Estado</th>
                    <th class="text-end">Acciones</th>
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
                        <td><?= esc($p["categoria"]) ?></td>
                        <td class="text-end"><?= number_format($p["precio"], 2) ?></td>
                        <td class="text-end">
                            <span class="badge <?= $low ? "badge-stock-low" : "badge-stock-ok" ?>">
                                <?= $stock ?>
                            </span>
                        </td>
                        <td class="text-end"><?= $min ?></td>
                        <td class="text-end"><?= $p["estado"] ? "Activo" : "Inactivo" ?></td>
                        <td class="text-end">
                            <a href="producto_form.php?id=<?= $p["id"] ?>" class="btn btn-sm btn-outline-primary btn-animated">Editar</a>
                            <a href="producto_eliminar.php?id=<?= $p["id"] ?>"
                               class="btn btn-sm btn-outline-danger btn-animated"
                               onclick="return confirm('¿Eliminar producto seleccionado?');">
                               Eliminar
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($productos)): ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted">No hay productos registrados aún.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . "/partials/footer.php"; ?>
