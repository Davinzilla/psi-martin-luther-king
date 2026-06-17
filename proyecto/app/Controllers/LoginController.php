<?php
namespace App\Controllers;

use App\Models\LoginModel;

class LoginController {
    public function index() {
        if (!empty($_SESSION['user'])) {
            header('Location: ?url=home/index');
            exit;
        }

        // Mensajes desde la sesión
        $error = $_SESSION['error'] ?? null;
        unset($_SESSION['error']);

        include __DIR__ . '/../Views/login.php';
    }

    public function autenticar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $usuario = trim($_POST['usuario'] ?? '');
            $clave = $_POST['clave'] ?? '';

            $modelo = new LoginModel();
            $user = $modelo->verificarCredenciales($usuario, $clave);

            if ($user) {
                // Guardar datos mínimos en sesión
                $_SESSION['user'] = [
                    'id' => $user['idUsuario'] ?? ($user['id'] ?? null),
                    'nombre' => ($user['nombre'] ?? '') . ' ' . ($user['apellido'] ?? ''),
                    'correo' => $user['correo'] ?? '',
                ];

                header('Location: ?url=home/index');
                exit;
            }

            $_SESSION['error'] = 'Usuario o contraseña incorrectos.';
            header('Location: ?url=login/index');
            exit;
        }
    }
}
