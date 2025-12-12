<?php
require_once __DIR__ . "/auth.php";

// Proveedores
$proveedores = $mysqli->query("SELECT * FROM proveedores ORDER BY nombre ASC")->fetch_all(MYSQLI_ASSOC);
// Productos
$productos = $mysqli->query("SELECT * FROM productos WHERE estado = 1 ORDER BY nombre ASC")->fetch_all(MYSQLI_ASSOC);

$errores = [];
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $proveedor_id = intval($_POST["proveedor_id"] ?? 0);
    $fecha = $_POST["fecha"] ?? date("Y-m-d");
    $items = $_POST["items"] ?? [];

    if ($proveedor_id <= 0) $errores[] = "Selecciona un proveedor.";
    if (empty($items)) $errores[] = "Agrega al menos un producto a la compra.";

    // Validar items
    $items_validos = [];
    $total = 0;
    foreach ($items as $item) {
        $producto_id = intval($item["producto_id"] ?? 0);
        $cantidad = intval($item["cantidad"] ?? 0);
        $precio = floatval($item["precio"] ?? 0);
        if ($producto_id > 0 && $cantidad > 0 && $precio > 0) {
            $subtotal = $cantidad * $precio;
            $items_validos[] = [
                "producto_id" => $producto_id,
                "cantidad" => $cantidad,
                "precio" => $precio,
                "subtotal" => $subtotal
            ];
            $total += $subtotal;
        }
    }

    if (empty($items_validos)) {
        $errores[] = "Los productos de la compra no son válidos.";
    }

    if (empty($errores)) {
        // Insertar compra
        $stmt = $mysqli->prepare("INSERT INTO compras (proveedor_id, fecha, total) VALUES (?,?,?)");
        $stmt->bind_param("isd", $proveedor_id, $fecha, $total);
        $stmt->execute();
        $compra_id = $stmt->insert_id;
        $stmt->close();

        // Insertar detalles y actualizar stock
        foreach ($items_validos as $it) {
            $stmt = $mysqli->prepare("INSERT INTO compra_detalles (compra_id, producto_id, cantidad, precio_unitario, subtotal) VALUES (?,?,?,?,?)");
            $stmt->bind_param("iiidd", $compra_id, $it["producto_id"], $it["cantidad"], $it["precio"], $it["subtotal"]);
            $stmt->execute();
            $stmt->close();

            // Aumentar stock
            $stmt = $mysqli->prepare("UPDATE productos SET stock = stock + ? WHERE id = ?");
            $stmt->bind_param("ii", $it["cantidad"], $it["producto_id"]);
            $stmt->execute();
            $stmt->close();
        }

        header("Location: compras.php");
        exit;
    }
}

include __DIR__ . "/partials/header.php";
?>

<div class="card card-elevated p-4 mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <div class="pill-section-title mb-1">Módulo Compras</div>
            <h4 class="fw-bold mb-0">Registrar nueva compra</h4>
        </div>
        <a href="compras.php" class="btn btn-outline-secondary btn-animated">Volver</a>
    </div>

    <?php if (!empty($errores)): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach ($errores as $e): ?>
                    <li><?= esc($e) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" id="form-compra">
        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <label class="form-label">Proveedor</label>
                <select name="proveedor_id" class="form-select" required>
                    <option value="">Selecciona...</option>
                    <?php foreach ($proveedores as $p): ?>
                        <option value="<?= $p["id"] ?>"><?= esc($p["nombre"]) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Fecha</label>
                <input type="date" name="fecha" class="form-control" value="<?= date("Y-m-d") ?>">
            </div>
        </div>

        <h6 class="fw-bold">Detalle de productos</h6>
        <div class="table-responsive mb-3">
            <table class="table align-middle" id="tabla-detalle">
                <thead>
                    <tr>
                        <th style="width:40%">Producto</th>
                        <th style="width:15%">Cantidad</th>
                        <th style="width:20%">Precio unit. (S/)</th>
                        <th style="width:20%">Subtotal (S/)</th>
                        <th style="width:5%"></th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
        <button type="button" class="btn btn-outline-primary btn-animated mb-3" id="btn-add-item">+ Agregar producto</button>

        <div class="d-flex justify-content-end mb-3">
            <div class="text-end">
                <div class="text-muted small">Total compra</div>
                <div class="fs-4 fw-bold" id="total-compra">S/ 0.00</div>
            </div>
        </div>

        <button class="btn btn-primary btn-animated">Registrar compra</button>
    </form>
</div>

<script>
const productosData = <?= json_encode($productos) ?>;

function addItemRow() {
    const tbody = document.querySelector("#tabla-detalle tbody");
    const tr = document.createElement("tr");
    tr.innerHTML = `
        <td>
            <select name="items[][producto_id]" class="form-select form-select-sm item-producto" required>
                <option value="">Selecciona producto...</option>
                ${productosData.map(p => `<option value="${p.id}">${p.nombre}</option>`).join("")}
            </select>
        </td>
        <td>
            <input type="number" min="1" name="items[][cantidad]" class="form-control form-control-sm item-cantidad" value="1">
        </td>
        <td>
            <input type="number" step="0.01" min="0.01" name="items[][precio]" class="form-control form-control-sm item-precio" value="0.00">
        </td>
        <td class="text-end">
            <span class="item-subtotal">0.00</span>
        </td>
        <td>
            <button type="button" class="btn btn-sm btn-outline-danger btn-animated btn-del-item">✕</button>
        </td>
    `;
    tbody.appendChild(tr);
    updateTotals();
}

function updateTotals() {
    let total = 0;
    document.querySelectorAll("#tabla-detalle tbody tr").forEach(tr => {
        const qty = parseFloat(tr.querySelector(".item-cantidad").value || "0");
        const price = parseFloat(tr.querySelector(".item-precio").value || "0");
        const subtotal = qty * price;
        tr.querySelector(".item-subtotal").textContent = subtotal.toFixed(2);
        total += subtotal;
    });
    document.querySelector("#total-compra").textContent = "S/ " + total.toFixed(2);
}

document.addEventListener("DOMContentLoaded", () => {
    document.getElementById("btn-add-item").addEventListener("click", addItemRow);
    addItemRow();

    document.querySelector("#tabla-detalle tbody").addEventListener("input", e => {
        if (e.target.classList.contains("item-cantidad") || e.target.classList.contains("item-precio")) {
            updateTotals();
        }
    });

    document.querySelector("#tabla-detalle tbody").addEventListener("click", e => {
        if (e.target.classList.contains("btn-del-item")) {
            e.target.closest("tr").remove();
            updateTotals();
        }
    });
});
</script>

<?php include __DIR__ . "/partials/footer.php"; ?>
