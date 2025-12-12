<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ⚙️ Configuración de base de datos
$db_host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "sistema_tienda";

$mysqli = new mysqli($db_host, $db_user, $db_pass, $db_name);

if ($mysqli->connect_errno) {
    die("Error de conexión a MySQL: " . $mysqli->connect_error);
}

$mysqli->set_charset("utf8mb4");

function esc($str) {
    return htmlspecialchars(isset($str) ? $str : "", ENT_QUOTES, "UTF-8");
}
?>
