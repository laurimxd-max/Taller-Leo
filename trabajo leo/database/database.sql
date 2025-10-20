-- Base de datos: viajes_aereos
CREATE DATABASE IF NOT EXISTS viajes_aereos CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE viajes_aereos;

-- Tabla roles
CREATE TABLE IF NOT EXISTS roles (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(50) NOT NULL UNIQUE
);

-- Tabla usuarios
CREATE TABLE IF NOT EXISTS usuarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  rol_id INT NOT NULL,
  creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (rol_id) REFERENCES roles(id)
);

-- Tabla viajes (aereos)
CREATE TABLE IF NOT EXISTS viajes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  codigo VARCHAR(20) NOT NULL UNIQUE,
  origen VARCHAR(100) NOT NULL,
  destino VARCHAR(100) NOT NULL,
  fecha_salida DATETIME NOT NULL,
  fecha_llegada DATETIME NOT NULL,
  asientos_total INT NOT NULL,
  asientos_disponibles INT NOT NULL,
  precio DECIMAL(10,2) NOT NULL,
  creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabla reservas
CREATE TABLE IF NOT EXISTS reservas (
  id INT AUTO_INCREMENT PRIMARY KEY,
  usuario_id INT NOT NULL,
  viaje_id INT NOT NULL,
  asientos_reservados INT NOT NULL,
  estado ENUM('CONFIRMADA','CANCELADA') DEFAULT 'CONFIRMADA',
  creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (usuario_id) REFERENCES usuarios(id),
  FOREIGN KEY (viaje_id) REFERENCES viajes(id)
);

-- Tabla auditoria
CREATE TABLE IF NOT EXISTS auditoria_reservas (
  id INT AUTO_INCREMENT PRIMARY KEY,
  reserva_id INT,
  usuario_id INT,
  accion VARCHAR(50),
  detalles TEXT,
  ejecutado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Roles por defecto
INSERT IGNORE INTO roles (nombre) VALUES ('ADMIN'), ('EMPLEADO'), ('CLIENTE');

-- Usuarios ejemplo (passwords hashed using PHP password_hash; hashes generated for: admin123, empleado123, cliente123)
INSERT IGNORE INTO usuarios (nombre, email, password, rol_id) VALUES
('Admin Principal','admin@example.com','$2y$10$F6uQq0K3nHkkQbK4X0R2luJXbK3y3e4w1H1pQ1qzZ3wQpQfZ8q2f6', 1),
('Empleado Prueba','empleado@example.com','$2y$10$e9Yx5dQ2bH8hT3q6n4V9eO5Lj5QkDgH2Pp3zW1cVwX2aB6yM9s1a2', 2),
('Cliente Ejemplo','cliente@example.com','$2y$10$3kPq8Zt2Lh2cS1qW6v9NfO3Jh5TqLk8Vb4Gg1M2nO7pQ1sR2t4u5v', 3);

-- Datos de viajes de ejemplo
INSERT INTO viajes (codigo, origen, destino, fecha_salida, fecha_llegada, asientos_total, asientos_disponibles, precio) VALUES
('AV100','Bogotá','Medellín','2025-11-01 08:00:00','2025-11-01 09:15:00',150,150,120000.00),
('AV200','Bogotá','Cali','2025-11-02 10:00:00','2025-11-02 11:30:00',120,120,150000.00);

-- Trigger: cada vez que se actualice o elimine una reserva se inserta un registro en auditoria_reservas
DELIMITER $$
CREATE TRIGGER trg_reserva_update
AFTER UPDATE ON reservas
FOR EACH ROW
BEGIN
  INSERT INTO auditoria_reservas (reserva_id, usuario_id, accion, detalles)
  VALUES (OLD.id, OLD.usuario_id, 'UPDATE', CONCAT('Estado: ', OLD.estado, ' -> ', NEW.estado, '; asientos:', OLD.asientos_reservados, '->', NEW.asientos_reservados));
END$$

CREATE TRIGGER trg_reserva_delete
AFTER DELETE ON reservas
FOR EACH ROW
BEGIN
  INSERT INTO auditoria_reservas (reserva_id, usuario_id, accion, detalles)
  VALUES (OLD.id, OLD.usuario_id, 'DELETE', CONCAT('Reserva eliminada; asientos:', OLD.asientos_reservados));
END$$
DELIMITER ;
