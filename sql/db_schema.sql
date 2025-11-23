CREATE DATABASE infocentro_db;
USE infocentro_db;

-- #######################################################
-- SCRIPT DE CREACIÓN DE BASE DE DATOS Y ESTRUCTURA DE TABLAS REFINADO
-- #######################################################

-- 1. TABLA: UsuariosComunes
CREATE TABLE UsuariosComunes (
    id_usuario INT PRIMARY KEY AUTO_INCREMENT,
    email VARCHAR(255) NOT NULL UNIQUE,
    contrasena_hash CHAR(97) NOT NULL, -- Usando CHAR(97) para Argon2/Bcrypt
    nombre VARCHAR(100),
    fecha_registro DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- 2. TABLA: Administradores
CREATE TABLE Administradores (
    id_admin INT PRIMARY KEY AUTO_INCREMENT,
    nombre_usuario VARCHAR(50) NOT NULL UNIQUE,
    contrasena_hash CHAR(97) NOT NULL
);

-- 3. TABLA: ConfiguracionAcceso
-- La cláusula CHECK asegura que solo puede existir el registro con ID = 1.
CREATE TABLE ConfiguracionAcceso (
    id_config INT PRIMARY KEY CHECK (id_config = 1), 
    clave_acceso_qr VARCHAR(255) NOT NULL,
    nombre_red_wifi VARCHAR(100),
    contrasena_wifi VARCHAR(100),
    ultima_modificacion DATETIME DEFAULT CURRENT_TIMESTAMP,
    admin_modificador_id INT, 

    FOREIGN KEY (admin_modificador_id) REFERENCES Administradores(id_admin)
);

-- 4. TABLA: RegistrosUso
-- Usa ENUM para garantizar solo los dos tipos de evento.
CREATE TABLE RegistrosUso (
    id_registro BIGINT PRIMARY KEY AUTO_INCREMENT,
    usuario_id INT NOT NULL,
    tipo_evento ENUM('LOGIN', 'QR_SCAN') NOT NULL, 
    fecha_hora DATETIME DEFAULT CURRENT_TIMESTAMP,
    ip_acceso VARCHAR(45),

    FOREIGN KEY (usuario_id) REFERENCES UsuariosComunes(id_usuario)
);

-- #######################################################
-- DATOS INICIALES NECESARIOS
-- #######################################################

-- Los hashes deben corresponder a la longitud elegida (CHAR(97)).
INSERT INTO Administradores (nombre_usuario, contrasena_hash)
VALUES
    ('adminpro01', '$2y$10$K93GA5Ksfk3.GjBLMwlgTu1wTxefYuaJdwCpXKyE6CgvmS/xv4Pge'),
    ('adminpro02', '$2y$10$pASLmWnj9wmTrN8G3vUJT.duMQ/nGerwFVvo40kVzLt/dxnC41mBC'),
    ('adminpro03', '$2y$10$6MN4iyV9iFS66coh1MHiaesVABxr18AJ.vXPxrXTTiXkX2f4fjGeK'),
    ('adminpro04', '$2y$10$/usUSwY6C75hyc8YHXO/zOKgbK30Uj45Mf8pa0todw47pcGKziWFu'),
    ('adminpro05', '$2y$10$bovij86Pyrsu3MFZ9M/0gOKt4uZ9RLS5E7y2TgUs4IkmCIfxwwAu2');

-- 2. Inserción Inicial de la Configuración de Acceso
INSERT INTO ConfiguracionAcceso (id_config, clave_acceso_qr, nombre_red_wifi, contrasena_wifi, admin_modificador_id)
VALUES (1, 'V9Xw@tXPAhnj#wV7dr0N', 'Red_Empresa_A', 'ClaveInicial', 1);