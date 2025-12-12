<?php
require_once __DIR__ . "/auth.php";

$id = intval($_GET["id"] ?? 0);
$edit = $id > 0;
$cliente = [
    "dni" => "",
    "nombre" => "",
    "telefono" => "",
    "direccion" => "",
    "email" => ""
];
$errores = [];

if ($edit) {
    $stmt = $mysqli->prepare("SELECT * FROM clientes WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $res = $stmt->get_result();
    $cliente = $res->fetch_assoc();
    $stmt->close();
    if (!$cliente) {
        header("Location: clientes.php");
        exit;
    }
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $dni = trim($_POST["dni"] ?? "");
    $nombre = trim($_POST["nombre"] ?? "");
    $telefono = trim($_POST["telefono"] ?? "");
    $direccion = trim($_POST["direccion"] ?? "");
    $email = trim($_POST["email"] ?? "");

    if ($dni === "" || strlen($dni) < 8) $errores[] = "DNI obligatorio (mínimo 8 caracteres).";
    if ($nombre === "") $errores[] = "Nombre es obligatorio.";
    if ($telefono === "") $errores[] = "Teléfono es obligatorio.";
    if ($direccion === "") $errores[] = "Dirección es obligatoria.";
    if ($email === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errores[] = "Email inválido.";

    if (empty($errores)) {
        if ($edit) {
            $stmt = $mysqli->prepare("UPDATE clientes SET dni=?, nombre=?, telefono=?, direccion=?, email=? WHERE id=?");
            $stmt->bind_param("sssssi", $dni, $nombre, $telefono, $direccion, $email, $id);
        } else {
            $stmt = $mysqli->prepare("INSERT INTO clientes (dni, nombre, telefono, direccion, email, fecha_registro) VALUES (?,?,?,?,?,NOW())");
            $stmt->bind_param("sssss", $dni, $nombre, $telefono, $direccion, $email);
        }
        $stmt->execute();
        $stmt->close();
        header("Location: clientes.php");
        exit;
    } else {
        $cliente = compact("dni","nombre","telefono","direccion","email");
    }
}

include __DIR__ . "/partials/header.php";
?>

<div class="card card-elevated p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <div class="pill-section-title mb-1">Módulo Clientes</div>
            <h4 class="fw-bold mb-0"><?= $edit ? "Editar cliente" : "Nuevo cliente" ?></h4>
        </div>
        <a href="clientes.php" class="btn btn-outline-secondary btn-animated">Volver</a>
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
        <div class="col-md-4">
            <label class="form-label">DNI</label>
            <input type="text" name="dni" class="form-control" value="<?= esc($cliente["dni"]) ?>" required>
        </div>
        <div class="col-md-8">
            <label class="form-label">Nombre completo</label>
            <input type="text" name="nombre" class="form-control" value="<?= esc($cliente["nombre"]) ?>" required>
        </div>
        <div class="col-md-4">
            <label class="form-label">Teléfono</label>
            <input type="text" name="telefono" class="form-control" value="<?= esc($cliente["telefono"]) ?>" required>
        </div>
        <div class="col-md-8">
            <label class="form-label">Dirección</label>
            <input type="text" name="direccion" class="form-control" value="<?= esc($cliente["direccion"]) ?>" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="<?= esc($cliente["email"]) ?>" required>
        </div>
        <div class="col-12 mt-3">
            <button class="btn btn-primary btn-animated"><?= $edit ? "Guardar cambios" : "Registrar cliente" ?></button>
        </div>
    </form>
</div>

<?php include __DIR__ . "/partials/footer.php"; ?>
