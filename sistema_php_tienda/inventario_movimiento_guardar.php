<?php
require_once __DIR__ . "/auth.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $producto_id = intval($_POST["producto_id"] ?? 0);
    $tipo = $_POST["tipo"] ?? "";
    $cantidad = intval($_POST["cantidad"] ?? 0);
    $motivo = trim($_POST["motivo"] ?? "");

    if ($producto_id > 0 && in_array($tipo, ["entrada","salida"]) && $cantidad > 0) {
        if ($tipo === "salida") {
            // Verificar stock suficiente
            $stmt = $mysqli->prepare("SELECT stock FROM productos WHERE id=?");
            $stmt->bind_param("i", $producto_id);
            $stmt->execute();
            $res = $stmt->get_result()->fetch_assoc();
            $stmt->close();
            if (!$res || $res["stock"] < $cantidad) {
                header("Location: inventario.php");
                exit;
            }
        }

        $stmt = $mysqli->prepare("INSERT INTO inventario_movimientos (producto_id, tipo, cantidad, motivo, fecha) VALUES (?,?,?,?,NOW())");
        $stmt->bind_param("isis", $producto_id, $tipo, $cantidad, $motivo);
        $stmt->execute();
        $stmt->close();

        if ($tipo === "entrada") {
            $stmt = $mysqli->prepare("UPDATE productos SET stock = stock + ? WHERE id=?");
            $stmt->bind_param("ii", $cantidad, $producto_id);
        } else {
            $stmt = $mysqli->prepare("UPDATE productos SET stock = GREATEST(stock - ?, 0) WHERE id=?");
            $stmt->bind_param("ii", $cantidad, $producto_id);
        }
        $stmt->execute();
        $stmt->close();
    }
}

header("Location: inventario.php");
exit;
?>
