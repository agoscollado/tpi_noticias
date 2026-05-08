CREATE DATABASE noticias_tp;
USE noticias_tp;

--USUARIOS
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100),
    email VARCHAR(100)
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
    fecha DATETIME
);

INSERT INTO usuarios(nombre,email)
VALUES
    ('Ana','ana@gmail.com'),
    ('Carlos','carlos@gmail.com');

INSERT INTO roles(nombre)
VALUES
    ('EDITOR'),
    ('VALIDADOR');

INSERT INTO usuario_roles(id_usuario,id_rol)
VALUES
    (1,1),
    (2,2);

