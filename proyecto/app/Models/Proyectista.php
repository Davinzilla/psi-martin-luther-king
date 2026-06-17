<?php
namespace App\Models;

use App\Config\Database;
use PDO;
use PDOException;

class Proyectista {
    private $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function obtenerPorProyecto($idProyecto) {
        $query = "SELECT p.* FROM proyectista p
                  INNER JOIN proyecto_proyectista pp ON pp.idProyectista = p.idProyectista
                  WHERE pp.idProyecto = :idProyecto AND p.activo = 1
                  ORDER BY p.idProyectista DESC";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':idProyecto', $idProyecto, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerIdsPorProyecto($idProyecto) {
        $query = "SELECT idProyectista FROM proyecto_proyectista WHERE idProyecto = :idProyecto";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':idProyecto', $idProyecto, PDO::PARAM_INT);
        $stmt->execute();
        return array_column($stmt->fetchAll(PDO::FETCH_ASSOC), 'idProyectista');
    }

    public function contarPorProyecto($idProyecto) {
        $query = "SELECT COUNT(*) FROM proyecto_proyectista WHERE idProyecto = :idProyecto";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':idProyecto', $idProyecto, PDO::PARAM_INT);
        $stmt->execute();
        return (int) $stmt->fetchColumn();
    }

    public function obtenerPorId($idProyectista) {
        $query = "SELECT * FROM proyectista WHERE idProyectista = :idProyectista LIMIT 1";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':idProyectista', $idProyectista, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function obtenerTodos() {
        $query = "SELECT * FROM proyectista WHERE activo = 1 ORDER BY nombre, apellido";
        $stmt = $this->db->query($query);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerTodosIncluyendoInactivos() {
        $query = "SELECT * FROM proyectista ORDER BY activo DESC, nombre, apellido";
        $stmt = $this->db->query($query);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerPorCedula($cedula) {
        $query = "SELECT * FROM proyectista WHERE cedula = :cedula LIMIT 1";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':cedula', $cedula);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function obtenerPorCedulaOCorreo($cedula, $correo) {
        $query = "SELECT * FROM proyectista WHERE cedula = :cedula OR correo = :correo LIMIT 1";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':cedula', $cedula);
        $stmt->bindParam(':correo', $correo);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function contarTodos() {
        $query = "SELECT COUNT(*) FROM proyectista WHERE activo = 1";
        $stmt = $this->db->query($query);
        return (int) $stmt->fetchColumn();
    }

    public function guardar($datos) {
        $query = "INSERT INTO proyectista (cedula, nombre, apellido, correo, telefono)
                  VALUES (:cedula, :nombre, :apellido, :correo, :telefono)";
        $stmt = $this->db->prepare($query);

        $stmt->bindParam(':cedula', $datos['cedula']);
        $stmt->bindParam(':nombre', $datos['nombre']);
        $stmt->bindParam(':apellido', $datos['apellido']);
        $stmt->bindParam(':correo', $datos['correo']);
        $stmt->bindParam(':telefono', $datos['telefono']);

        if ($stmt->execute()) {
            return (int) $this->db->lastInsertId();
        }

        return false;
    }

    public function enlazarAProyecto($idProyecto, $idProyectista) {
        $query = "INSERT IGNORE INTO proyecto_proyectista (idProyecto, idProyectista)
                  VALUES (:idProyecto, :idProyectista)";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':idProyecto', $idProyecto, PDO::PARAM_INT);
        $stmt->bindParam(':idProyectista', $idProyectista, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function desvincularDeProyecto($idProyecto, $idProyectista) {
        $query = "DELETE FROM proyecto_proyectista WHERE idProyecto = :idProyecto AND idProyectista = :idProyectista";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':idProyecto', $idProyecto, PDO::PARAM_INT);
        $stmt->bindParam(':idProyectista', $idProyectista, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function contarAsignaciones($idProyectista) {
        $query = "SELECT COUNT(*) FROM proyecto_proyectista WHERE idProyectista = :idProyectista";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':idProyectista', $idProyectista, PDO::PARAM_INT);
        $stmt->execute();
        return (int) $stmt->fetchColumn();
    }

    public function tieneProyectoAsignado($idProyectista) {
        return $this->contarAsignaciones($idProyectista) > 0;
    }

    public function actualizar($idProyectista, $datos) {
        $query = "UPDATE proyectista SET cedula = :cedula, nombre = :nombre, apellido = :apellido,
                  correo = :correo, telefono = :telefono WHERE idProyectista = :idProyectista";
        $stmt = $this->db->prepare($query);

        $stmt->bindParam(':cedula', $datos['cedula']);
        $stmt->bindParam(':nombre', $datos['nombre']);
        $stmt->bindParam(':apellido', $datos['apellido']);
        $stmt->bindParam(':correo', $datos['correo']);
        $stmt->bindParam(':telefono', $datos['telefono']);
        $stmt->bindParam(':idProyectista', $idProyectista, PDO::PARAM_INT);

        return $stmt->execute();
    }

    public function eliminar($idProyectista) {
        $query = "DELETE FROM proyectista WHERE idProyectista = :idProyectista";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':idProyectista', $idProyectista, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function desactivar($idProyectista) {
        $query = "UPDATE proyectista SET activo = 0 WHERE idProyectista = :idProyectista";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':idProyectista', $idProyectista, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function activar($idProyectista) {
        $query = "UPDATE proyectista SET activo = 1 WHERE idProyectista = :idProyectista";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':idProyectista', $idProyectista, PDO::PARAM_INT);
        return $stmt->execute();
    }
}