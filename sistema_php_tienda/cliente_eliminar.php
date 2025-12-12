<?php
require_once __DIR__ . "/auth.php";
$id = intval($_GET["id"] ?? 0);
if ($id > 0) {
    $stmt = $mysqli->prepare("DELETE FROM clientes WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
}
header("Location: clientes.php");
exit;
?>
