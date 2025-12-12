<?php
require_once __DIR__ . "/auth.php";
$id = intval($_GET["id"] ?? 0);
if ($id > 0) {
    // Eliminar detalles de compras que referencian este producto
    $stmt = $mysqli->prepare("DELETE FROM compra_detalles WHERE producto_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    $stmt = $mysqli->prepare("DELETE FROM productos WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
}
header("Location: productos.php");
exit;
?>
