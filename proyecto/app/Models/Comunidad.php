<?php

class ComunidadModel {
    private $db;

    // El constructor recibe la conexión activa a la base de datos
    public function __construct($conexion) {
        $this->db = $conexion;
    }

    // 1. READ: Obtener todas las comunidades registradas
    public function obtenerComunidades() {
        $query = "SELECT * FROM comunidades ORDER BY id DESC";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // 2. CREATE: Insertar una nueva comunidad
    public function insertarComunidad($nombre, $direccion, $tipo_comunidad) {
        $query = "INSERT INTO comunidades (nombre, direccion, tipo_comunidad) 
                  VALUES (:nombre, :direccion, :tipo_comunidad)";
        $stmt = $this->db->prepare($query);
        
        // Vinculamos los parámetros para evitar Inyección SQL
        $stmt->bindParam(':nombre', $nombre);
        $stmt->bindParam(':direccion', $direccion);
        $stmt->bindParam(':tipo_comunidad', $tipo_comunidad);
        
        return $stmt->execute();
    }

    // 3. READ SINGLE: Obtener una sola comunidad por su ID (Para editar)
    public function obtenerComunidadPorId($id) {
        $query = "SELECT * FROM comunidades WHERE id = :id LIMIT 1";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // 4. UPDATE: Actualizar los datos de una comunidad existente
    public function actualizarComunidad($id, $nombre, $direccion, $tipo_comunidad) {
        $query = "UPDATE comunidades 
                  SET nombre = :nombre, direccion = :direccion, tipo_comunidad = :tipo_comunidad 
                  WHERE id = :id";
        $stmt = $this->db->prepare($query);
        
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->bindParam(':nombre', $nombre);
        $stmt->bindParam(':direccion', $direccion);
        $stmt->bindParam(':tipo_comunidad', $tipo_comunidad);
        
        return $stmt->execute();
    }

    // 5. DELETE: Eliminar una comunidad del sistema
    public function eliminarComunidad($id) {
        $query = "DELETE FROM comunidades WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }
}