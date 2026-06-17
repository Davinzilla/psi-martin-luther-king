<?php
// Vista de login sin el menú lateral
$error = $error ?? ($_SESSION['error'] ?? null);
unset($_SESSION['error']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistema PSI-MLK</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f4f6f9; display:flex; align-items:center; justify-content:center; height:100vh; }
        .login-card { width: 100%; max-width: 420px; }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="card shadow-sm">
            <div class="card-body">
                <h3 class="mb-3">Iniciar sesión</h3>
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>
                <form action="?url=login/autenticar" method="post" autocomplete="off">
                    <div class="mb-3">
                        <label class="form-label">Usuario / Correo</label>
                        <input type="text" name="usuario" class="form-control" required autocomplete="off">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Contraseña</label>
                        <input type="password" name="clave" class="form-control" required autocomplete="new-password">
                    </div>
                    <div class="d-grid">
                        <button class="btn btn-primary" type="submit">Iniciar sesión</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
