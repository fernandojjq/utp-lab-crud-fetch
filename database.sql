-- Script para la creación de la base de datos y la tabla de productos
-- Autores: Fernando Jiménez, Bryan Law

-- Elimina la base de datos si ya existe para empezar desde cero
DROP DATABASE IF EXISTS productosdb;

-- Crea la nueva base de datos
CREATE DATABASE productosdb;

-- Selecciona la base de datos para trabajar en ella
USE productosdb;

-- Crea la tabla 'productos' con la estructura requerida
CREATE TABLE productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    codigo VARCHAR(20) NOT NULL,
    producto VARCHAR(100) NOT NULL,
    precio DECIMAL(10,2) NOT NULL,
    cantidad INT NOT NULL
);

-- Opcional: Se puede añadir una restricción para que el 'codigo' sea único
-- ALTER TABLE productos ADD UNIQUE (codigo);