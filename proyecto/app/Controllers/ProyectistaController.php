<?php
namespace App\Controllers;

use App\Models\Proyectista;

class ProyectistaController {
    private $proyectista;

    public function __construct() {
        $this->proyectista = new Proyectista();
    }

    public function index() {
        $proyectistas = $this->proyectista->obtenerTodosIncluyendoInactivos();
        include __DIR__ . '/../Views/layouts/header.php';
        include __DIR__ . '/../Views/layouts/sidebar.php';
        include __DIR__ . '/../Views/proyectista/listar.php';
        include __DIR__ . '/../Views/layouts/footer.php';
    }

    public function crear() {
        $old = $_SESSION['old'] ?? [];
        unset($_SESSION['old']);
        include __DIR__ . '/../Views/layouts/header.php';
        include __DIR__ . '/../Views/layouts/sidebar.php';
        include __DIR__ . '/../Views/proyectista/crear.php';
        include __DIR__ . '/../Views/layouts/footer.php';
    }

    public function guardar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $datos = [
                'cedula' => trim($_POST['cedula'] ?? ''),
                'nombre' => trim($_POST['nombre'] ?? ''),
                'apellido' => trim($_POST['apellido'] ?? ''),
                'correo' => trim($_POST['correo'] ?? ''),
                'telefono' => trim($_POST['telefono'] ?? ''),
            ];

            if ($datos['cedula'] === '' || $datos['nombre'] === '' || $datos['apellido'] === '' || $datos['correo'] === '') {
                $_SESSION['error'] = 'Cédula, nombre, apellido y correo son obligatorios.';
                $_SESSION['old'] = $datos;
                header('Location: ?url=proyectista/crear');
                exit;
            }

            $existente = $this->proyectista->obtenerPorCedulaOCorreo($datos['cedula'], $datos['correo']);
            if ($existente) {
                $_SESSION['error'] = 'Ya existe un proyectista con esa cédula o correo.';
                $_SESSION['old'] = $datos;
                header('Location: ?url=proyectista/crear');
                exit;
            }

            $proyectistaId = $this->proyectista->guardar($datos);
            if ($proyectistaId) {
                $_SESSION['success'] = 'Proyectista registrado correctamente.';
                header('Location: ?url=proyectista/index');
                exit;
            }

            $_SESSION['error'] = 'No se pudo guardar el proyectista. Intenta nuevamente.';
            $_SESSION['old'] = $datos;
            header('Location: ?url=proyectista/crear');
            exit;
        }

        header('Location: ?url=proyectista/index');
        exit;
    }

    public function editar($id = null) {
        $id = intval($id);
        $proyectistaData = $this->proyectista->obtenerPorId($id);

        if (!$proyectistaData) {
            $_SESSION['error'] = 'Proyectista no encontrado.';
            header('Location: ?url=proyectista/index');
            exit;
        }

        $old = $_SESSION['old'] ?? null;
        unset($_SESSION['old']);
        include __DIR__ . '/../Views/layouts/header.php';
        include __DIR__ . '/../Views/layouts/sidebar.php';
        include __DIR__ . '/../Views/proyectista/editar.php';
        include __DIR__ . '/../Views/layouts/footer.php';
    }

    public function actualizar($id = null) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = intval($id);
            $proyectistaData = $this->proyectista->obtenerPorId($id);

            if (!$proyectistaData) {
                $_SESSION['error'] = 'Proyectista no encontrado.';
                header('Location: ?url=proyectista/index');
                exit;
            }

            $datos = [
                'cedula' => trim($_POST['cedula'] ?? ''),
                'nombre' => trim($_POST['nombre'] ?? ''),
                'apellido' => trim($_POST['apellido'] ?? ''),
                'correo' => trim($_POST['correo'] ?? ''),
                'telefono' => trim($_POST['telefono'] ?? ''),
            ];

            if ($datos['cedula'] === '' || $datos['nombre'] === '' || $datos['apellido'] === '' || $datos['correo'] === '') {
                $_SESSION['error'] = 'Cédula, nombre, apellido y correo son obligatorios.';
                $_SESSION['old'] = $datos;
                header('Location: ?url=proyectista/editar/' . $id);
                exit;
            }

            $actualizado = $this->proyectista->actualizar($id, $datos);
            if ($actualizado) {
                $_SESSION['success'] = 'Proyectista actualizado correctamente.';
                header('Location: ?url=proyectista/index');
                exit;
            }

            $_SESSION['error'] = 'No se pudo actualizar el proyectista. Intenta nuevamente.';
            $_SESSION['old'] = $datos;
            header('Location: ?url=proyectista/editar/' . $id);
            exit;
        }

        header('Location: ?url=proyectista/index');
        exit;
    }

    public function desactivar($id = null) {
        $id = intval($id);
        $proyectistaData = $this->proyectista->obtenerPorId($id);

        if (!$proyectistaData) {
            $_SESSION['error'] = 'Proyectista no encontrado.';
            header('Location: ?url=proyectista/index');
            exit;
        }

        if ($this->proyectista->tieneProyectoAsignado($id)) {
            $_SESSION['error'] = 'No se puede desactivar un proyectista que está asignado a un proyecto. Desvincúlelo primero.';
            header('Location: ?url=proyectista/index');
            exit;
        }

        $this->proyectista->desactivar($id);
        $_SESSION['success'] = 'Proyectista desactivado correctamente.';
        header('Location: ?url=proyectista/index');
        exit;
    }

    public function activar($id = null) {
        $id = intval($id);
        $this->proyectista->activar($id);
        $_SESSION['success'] = 'Proyectista activado correctamente.';
        header('Location: ?url=proyectista/index');
        exit;
    }
}