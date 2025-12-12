<?php
require_once __DIR__ . "/auth.php";

$id = intval($_GET["id"] ?? 0);
$edit = $id > 0;
$producto = [
    "nombre" => "",
    "categoria" => "",
    "precio" => "",
    "stock" => "",
    "stock_minimo" => "",
    "estado" => 1
];
$errores = [];

if ($edit) {
    $stmt = $mysqli->prepare("SELECT * FROM productos WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $res = $stmt->get_result();
    $producto = $res->fetch_assoc();
    $stmt->close();
    if (!$producto) {
        header("Location: productos.php");
        exit;
    }
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombre = trim($_POST["nombre"] ?? "");
    $categoria = trim($_POST["categoria"] ?? "");
    $precio = floatval($_POST["precio"] ?? 0);
    $stock = intval($_POST["stock"] ?? 0);
    $stock_minimo = intval($_POST["stock_minimo"] ?? 0);
    $estado = isset($_POST["estado"]) ? 1 : 0;

    if ($nombre === "") $errores[] = "Nombre es obligatorio.";
    if ($categoria === "") $errores[] = "Categoría es obligatoria.";
    if ($precio <= 0) $errores[] = "Precio debe ser mayor a 0.";
    if ($stock < 0) $errores[] = "Stock no puede ser negativo.";
    if ($stock_minimo < 0) $errores[] = "Stock mínimo no puede ser negativo.";

    if (empty($errores)) {
        if ($edit) {
            $stmt = $mysqli->prepare("UPDATE productos SET nombre=?, categoria=?, precio=?, stock=?, stock_minimo=?, estado=? WHERE id=?");
            $stmt->bind_param("ssdiisi", $nombre, $categoria, $precio, $stock, $stock_minimo, $estado, $id);
        } else {
            $stmt = $mysqli->prepare("INSERT INTO productos (nombre, categoria, precio, stock, stock_minimo, estado) VALUES (?,?,?,?,?,?)");
            $stmt->bind_param("ssdiis", $nombre, $categoria, $precio, $stock, $stock_minimo, $estado);
        }
        $stmt->execute();
        $stmt->close();
        header("Location: productos.php");
        exit;
    } else {
        $producto = [
            "nombre" => $nombre,
            "categoria" => $categoria,
            "precio" => $precio,
            "stock" => $stock,
            "stock_minimo" => $stock_minimo,
            "estado" => $estado
        ];
    }
}

include __DIR__ . "/partials/header.php";
?>

<div class="card card-elevated p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <div class="pill-section-title mb-1">Módulo Productos</div>
            <h4 class="fw-bold mb-0"><?= $edit ? "Editar producto" : "Nuevo producto" ?></h4>
        </div>
        <a href="productos.php" class="btn btn-outline-secondary btn-animated">Volver</a>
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

    <form method="POST" class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Nombre</label>
            <input type="text" name="nombre" class="form-control" value="<?= esc($producto["nombre"]) ?>" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Categoría</label>
            <input type="text" name="categoria" class="form-control" value="<?= esc($producto["categoria"]) ?>" required>
        </div>
        <div class="col-md-4">
            <label class="form-label">Precio (S/)</label>
            <input type="number" step="0.01" name="precio" class="form-control" value="<?= esc($producto["precio"]) ?>" required>
        </div>
        <div class="col-md-4">
            <label class="form-label">Stock</label>
            <input type="number" name="stock" class="form-control" value="<?= esc($producto["stock"]) ?>" required>
        </div>
        <div class="col-md-4">
            <label class="form-label">Stock mínimo</label>
            <input type="number" name="stock_minimo" class="form-control" value="<?= esc($producto["stock_minimo"]) ?>" required>
        </div>
        <div class="col-md-4">
            <div class="form-check mt-4">
                <input class="form-check-input" type="checkbox" name="estado" id="estado"
                    <?= $producto["estado"] ? "checked" : "" ?>>
                <label class="form-check-label" for="estado">
                    Producto activo
                </label>
            </div>
        </div>
        <div class="col-12 mt-3">
            <button class="btn btn-primary btn-animated"><?= $edit ? "Guardar cambios" : "Registrar producto" ?></button>
        </div>
    </form>
</div>

<?php include __DIR__ . "/partials/footer.php"; ?>
