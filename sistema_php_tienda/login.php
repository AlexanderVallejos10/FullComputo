<?php
require_once __DIR__ . "/config.php";

if (isset($_SESSION["user_id"])) {
    header("Location: dashboard.php");
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = isset($_POST["username"]) ? trim($_POST["username"]) : "";
    $password = isset($_POST["password"]) ? trim($_POST["password"]) : "";

    if ($username === "" || $password === "") {
        $error = "Por favor, completa usuario y contraseña.";
    } else {

        $query = "SELECT * FROM users WHERE username = '$username' LIMIT 1";
        $result = $mysqli->query($query);

        if ($result && $result->num_rows > 0) {
            $user = $result->fetch_assoc();

            // LOGIN SIN HASH — COMPARA TEXTO
            if ($password === $user["password_hash"]) {

                $_SESSION["user_id"] = $user["id"];
                $_SESSION["username"] = $user["username"];
                $_SESSION["nombre"] = $user["nombre"];

                header("Location: dashboard.php");
                exit;
            } else {
                $error = "Contraseña incorrecta.";
            }
        } else {
            $error = "Usuario no encontrado.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login - Sistema Tienda</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/styles.css" rel="stylesheet">
</head>
<body class="d-flex align-items-center justify-content-center min-vh-100">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-4">
                <div class="card card-elevated p-4">
                    <div class="text-center mb-3">
                        <div class="pill-section-title mb-2">MÓDULO LOGIN</div>
                        <h4 class="fw-bold">Bienvenido</h4>
                        <p class="text-muted mb-0">Inicia sesión para continuar</p>
                    </div>

                    <?php if ($error): ?>
                        <div class="alert alert-danger py-2"><?= $error ?></div>
                    <?php endif; ?>

                    <form method="POST" novalidate>
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control" name="username" placeholder="Usuario">
                            <label>Usuario</label>
                        </div>

                        <div class="form-floating mb-3">
                            <input type="password" class="form-control" name="password" placeholder="Contraseña">
                            <label>Contraseña</label>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 btn-animated">
                            Ingresar
                        </button>
                    </form>

                    
                </div>
            </div>
        </div>
    </div>
</body>
</html>
