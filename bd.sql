CREATE DATABASE noticias_tp;
USE noticias_tp;

--USUARIOS
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100),
    email VARCHAR(100),
    password VARCHAR(255) NOT NULL,
    es_editor TINYINT(1) DEFAULT 0,
    es_validador TINYINT(1) DEFAULT 0
);

--ROLES
CREATE TABLE roles(
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100)
);

--RELACION USAURIO-ROL
CREATE TABLE usuario_roles(
    id_usuario INT,
    id_rol INT,
    PRIMARY KEY(id_usuario, id_rol)
);

--NOTICIAS
CREATE TABLE noticias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(100),
    descripcion TEXT,
    estado VARCHAR(100),
    fecha_creacion DATETIME,
    fecha_publicacion DATETIME NULL,
    id_autor INT
);

--HISTORIAL
CREATE TABLE historial (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT,
    id_noticia INT,
    estado_anterior VARCHAR(50),
    estado_nuevo VARCHAR(50),
    accion VARCHAR(50),
    fecha DATETIME NOT NULL
);

--PARAMETROS
CREATE TABLE parametros (
    id INT AUTO_INCREMENT PRIMARY KEY,
    dias_expiracion INT NOT NULL,
    max_imagen_mb INT NOT NULL
);

INSERT INTO usuarios(nombre,email, password)
VALUES
    ('Ana','ana@gmail.com', '1234'),
    ('Carlos','carlos@gmail.com', '5678');

INSERT INTO roles(nombre)
VALUES
    ('EDITOR'),
    ('VALIDADOR');

INSERT INTO usuario_roles(id_usuario,id_rol)
VALUES
    (1,1),
    (2,2);

INSERT INTO parametros (dias_expiracion, max_imagen_mb)
VALUES (7, 2);

ALTER TABLE noticias
ADD imagen VARCHAR(255) NULL;

