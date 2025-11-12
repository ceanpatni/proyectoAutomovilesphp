-- mysql_init.sql
CREATE DATABASE IF NOT EXISTS proyecto_automoviles CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE proyecto_automoviles;

-- Tabla marcas
CREATE TABLE IF NOT EXISTS marcas (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nombre_marca VARCHAR(191) NOT NULL UNIQUE,
  pais VARCHAR(100) NOT NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabla personas
CREATE TABLE IF NOT EXISTS personas (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(191) NOT NULL,
  cedula VARCHAR(100) NOT NULL UNIQUE,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabla vehiculos
CREATE TABLE IF NOT EXISTS vehiculos (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  modelo VARCHAR(191) NOT NULL,
  marca_id BIGINT UNSIGNED NOT NULL,
  numero_puertas INT NOT NULL,
  color VARCHAR(50),
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  CONSTRAINT fk_vehiculos_marca FOREIGN KEY (marca_id) REFERENCES marcas(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabla vehiculo_persona (many-to-many)
CREATE TABLE IF NOT EXISTS vehiculo_persona (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  vehiculo_id BIGINT UNSIGNED NOT NULL,
  persona_id BIGINT UNSIGNED NOT NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  CONSTRAINT fk_vp_vehiculo FOREIGN KEY (vehiculo_id) REFERENCES vehiculos(id) ON DELETE CASCADE,
  CONSTRAINT fk_vp_persona FOREIGN KEY (persona_id) REFERENCES personas(id) ON DELETE CASCADE,
  UNIQUE KEY ux_vp (vehiculo_id, persona_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
