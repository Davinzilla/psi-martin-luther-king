<?php
namespace App\Controllers;

class AuthController {
    public function logout() {
        // La sesión ya se inicia en public/index.php, pero nos aseguramos
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        session_unset();
        session_destroy();

        header('Location: ?url=login/index');
        exit;
    }
}
