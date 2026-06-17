<?php
namespace App\Models;

class LoginModel {
    private $usuarioModel;

    public function __construct() {
        $this->usuarioModel = new Usuario();
    }

    /**
     * Verifica credenciales y devuelve el registro de usuario o false.
     */
    public function verificarCredenciales(string $usuario, string $clave) {
        $user = $this->usuarioModel->consultarPorCorreo($usuario);

        if ($user && isset($user['clave'])) {
            if (isset($user['estado']) && $user['estado'] !== 'Activo') {
                return false;
            }

            // Validación por hash cuando la contraseña está guardada con password_hash().
            if (password_verify($clave, $user['clave'])) {
                return $user;
            }

            // Soporte temporal para contraseñas en texto plano si la base de datos aún no usa hash.
            if ($clave === $user['clave']) {
                return $user;
            }
        }

        return false;
    }
}
