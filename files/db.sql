-- Script de base de datos para el proyecto de consolas
CREATE DATABASE IF NOT EXISTS ConsolasDB;
USE ConsolasDB;

DROP TABLE IF EXISTS USERS;
DROP TABLE IF EXISTS LISTA;

-- Tabla USERS (id único pero NO primary key)
CREATE TABLE USERS (
    id INT NOT NULL,
    nombre VARCHAR(100) NOT NULL,
    correo VARCHAR(100) NOT NULL,
    contrasenia VARCHAR(100) NOT NULL,
    UNIQUE KEY uq_users_id (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabla LISTA (id único pero NO primary key)
CREATE TABLE LISTA (
    id INT NOT NULL,
    marca VARCHAR(50) NOT NULL,
    modelo VARCHAR(100) NOT NULL,
    color VARCHAR(50) NOT NULL,
    fecha_lanzamiento DATE NOT NULL,
    UNIQUE KEY uq_lista_id (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Datos de ejemplo para USERS
INSERT INTO USERS (id, nombre, correo, contrasenia) VALUES
(1,  'Juan Perez',        'juan.perez@example.com',        '123456'),
(2,  'Maria Lopez',       'maria.lopez@example.com',       'password1'),
(3,  'Carlos Gomez',      'carlos.gomez@example.com',      'qwerty'),
(4,  'Ana Hernandez',     'ana.hernandez@example.com',     'abc123'),
(5,  'Luis Rodriguez',    'luis.rodriguez@example.com',    'miClave'),
(6,  'Sofia Martinez',    'sofia.martinez@example.com',    'sofia2025'),
(7,  'Pedro Sanchez',     'pedro.sanchez@example.com',     'pedroPass'),
(8,  'Laura Ramirez',     'laura.ramirez@example.com',     'l4ur4'),
(9,  'Diego Torres',      'diego.torres@example.com',      'torres91'),
(10, 'Valeria Chavez',    'valeria.chavez@example.com',    'vale123');

-- Datos de ejemplo para LISTA
INSERT INTO LISTA (id, marca, modelo, color, fecha_lanzamiento) VALUES
(1,  'Sony',      'PlayStation 5',      'Blanco',        '2020-11-12'),
(2,  'Microsoft', 'Xbox Series X',      'Negro',         '2020-11-10'),
(3,  'Nintendo',  'Switch',             'Rojo/Azul',     '2017-03-03'),
(4,  'Sony',      'PlayStation 4',      'Negro',         '2013-11-15'),
(5,  'Microsoft', 'Xbox One',           'Negro',         '2013-11-22'),
(6,  'Nintendo',  'Wii',                'Blanco',        '2006-11-19'),
(7,  'Sony',      'PlayStation 3',      'Negro',         '2006-11-11'),
(8,  'Microsoft', 'Xbox 360',           'Blanco',        '2005-11-22'),
(9,  'Nintendo',  'GameCube',           'Morado',        '2001-09-14'),
(10, 'Sega',      'Dreamcast',          'Blanco',        '1998-11-27');
