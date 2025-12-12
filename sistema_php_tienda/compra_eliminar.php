<?php
require_once __DIR__ . "/auth.php";
$id = intval($_GET["id"] ?? 0);
if ($id > 0) {
    // Recuperar detalles para revertir stock
    $stmt = $mysqli->prepare("SELECT producto_id, cantidad FROM compra_detalles WHERE compra_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $det = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();

    foreach ($det as $d) {
        $stmt = $mysqli->prepare("UPDATE productos SET stock = GREATEST(stock - ?, 0) WHERE id = ?");
        $stmt->bind_param("ii", $d["cantidad"], $d["producto_id"]);
        $stmt->execute();
        $stmt->close();
    }

    $stmt = $mysqli->prepare("DELETE FROM compra_detalles WHERE compra_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    $stmt = $mysqli->prepare("DELETE FROM compras WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
}
header("Location: compras.php");
exit;
?>
