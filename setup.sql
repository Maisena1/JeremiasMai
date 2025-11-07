CREATE DATABASE IF NOT EXISTS masterx;
USE masterx;

CREATE TABLE IF NOT EXISTS articulo (
id INT PRIMARY KEY AUTO_INCREMENT,
nombre TEXT NOT NULL,
descripcion TEXT ,
cantidad INT,
precio DECIMAL,
fecha_ingreso DATE,
proveedor_id INT,
categoria_id INT,
FOREIGN KEY(proveedor_id) REFERENCES proveedor(id),
FOREIGN KEY(categoria_id) REFERENCES categoria(id)
) ;
CREATE TABLE IF NOT EXISTS proveedor (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nombre TEXT NOT NULL,
    contacto TEXT
);
CREATE TABLE IF NOT EXISTS categoria (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nombre TEXT NOT NULL
);
CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    usuario TEXT NOT NULL,
    nombre TEXT NOT NULL,
    apellido TEXT NOT NULL,
    pass TEXT NOT NULL
);