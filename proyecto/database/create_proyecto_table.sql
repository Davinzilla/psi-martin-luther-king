-- SQL para crear la tabla de líneas de investigación
CREATE TABLE IF NOT EXISTS linea_investigacion (
    idLineaInvestigacion INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(255) NOT NULL,
    descripcion TEXT NULL,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Inserción inicial de líneas de investigación
INSERT INTO linea_investigacion (nombre, descripcion)
SELECT * FROM (SELECT 'Desarrollo de Software Sociotecnológico' AS nombre, 'Proyectos orientados al diseño e implementación de soluciones de software para comunidades.' AS descripcion) AS tmp
WHERE NOT EXISTS (SELECT 1 FROM linea_investigacion LIMIT 1);

INSERT INTO linea_investigacion (nombre, descripcion)
SELECT * FROM (SELECT 'Gestión y Participación Comunitaria' AS nombre, 'Estudios y propuestas que fortalecen la interacción entre universidad y comunidad.' AS descripcion) AS tmp
WHERE NOT EXISTS (SELECT 1 FROM linea_investigacion WHERE nombre = 'Gestión y Participación Comunitaria');

INSERT INTO linea_investigacion (nombre, descripcion)
SELECT * FROM (SELECT 'Innovación y Tecnología Social' AS nombre, 'Investigación sobre tecnologías apropiadas para contextos sociales.' AS descripcion) AS tmp
WHERE NOT EXISTS (SELECT 1 FROM linea_investigacion WHERE nombre = 'Innovación y Tecnología Social');

-- SQL para crear la tabla proyecto
CREATE TABLE IF NOT EXISTS proyecto (
    idProyecto INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(255) NOT NULL,
    objetivoGeneral TEXT NOT NULL,
    descripcion TEXT NULL,
    idLineaInvestigacion INT NULL,
    trayecto VARCHAR(100) NULL,
    tutor VARCHAR(255) NULL,
    docenteFormador VARCHAR(255) NULL,
    comunidad VARCHAR(255) NOT NULL,
    fechaInicio DATE NOT NULL,
    fechaFin DATE NULL,
    estado VARCHAR(50) NOT NULL DEFAULT 'Activo',
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (idLineaInvestigacion) REFERENCES linea_investigacion(idLineaInvestigacion) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- SQL para crear la tabla proyectista
CREATE TABLE IF NOT EXISTS proyectista (
    idProyectista INT AUTO_INCREMENT PRIMARY KEY,
    cedula VARCHAR(50) NOT NULL UNIQUE,
    nombre VARCHAR(255) NOT NULL,
    apellido VARCHAR(255) NOT NULL,
    correo VARCHAR(255) NOT NULL UNIQUE,
    telefono VARCHAR(100) NULL,
    activo TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Agregar columna activo si no existe (para BD ya creadas)
ALTER TABLE proyectista ADD COLUMN IF NOT EXISTS activo TINYINT(1) NOT NULL DEFAULT 1;

-- SQL para crear la tabla de relación proyecto - proyectista
CREATE TABLE IF NOT EXISTS proyecto_proyectista (
    id INT AUTO_INCREMENT PRIMARY KEY,
    idProyecto INT NOT NULL,
    idProyectista INT NOT NULL,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_proyecto_proyectista (idProyecto, idProyectista),
    FOREIGN KEY (idProyecto) REFERENCES proyecto(idProyecto) ON DELETE CASCADE,
    FOREIGN KEY (idProyectista) REFERENCES proyectista(idProyectista) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Migración de datos antiguos desde proyectista.idProyecto a la tabla de relación
INSERT IGNORE INTO proyecto_proyectista (idProyecto, idProyectista)
SELECT idProyecto, idProyectista FROM proyectista WHERE idProyecto IS NOT NULL;

ALTER TABLE proyectista DROP COLUMN IF EXISTS idProyecto;

-- SQL para crear la tabla comunidades
CREATE TABLE IF NOT EXISTS comunidades (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(255) NOT NULL,
    direccion VARCHAR(255) NULL,
    tipo_comunidad VARCHAR(100) NULL,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- SQL para crear la tabla de usuarios del sistema
CREATE TABLE IF NOT EXISTS usuario (
    idUsuario INT AUTO_INCREMENT PRIMARY KEY,
    cedula VARCHAR(50) NULL,
    nombre VARCHAR(255) NOT NULL,
    apellido VARCHAR(255) NULL,
    correo VARCHAR(255) NOT NULL UNIQUE,
    clave VARCHAR(255) NOT NULL,
    estado VARCHAR(20) NOT NULL DEFAULT 'Activo',
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Usuario administrador por defecto para acceso inicial
INSERT INTO usuario (cedula, nombre, apellido, correo, clave, estado)
SELECT * FROM (SELECT '00000000' AS cedula, 'Admin' AS nombre, 'Sistema' AS apellido, 'admin@ejemplo.com' AS correo, '$2y$10$y7QOPhABGVV./UQ.L0odZe/yi5uCmR5bgNPi5oxeV.bPnr4dTIP2W' AS clave, 'Activo' AS estado) AS tmp
WHERE NOT EXISTS (SELECT 1 FROM usuario WHERE correo = 'admin@ejemplo.com');