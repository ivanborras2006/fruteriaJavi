CREATE DATABASE IF NOT EXISTS fruteria CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE fruteria;

CREATE TABLE IF NOT EXISTS frutas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    precio DECIMAL(10, 2) NOT NULL,
    cantidad INT NOT NULL,
    imagen VARCHAR(500) NOT NULL
);

CREATE USER IF NOT EXISTS 'fruteria'@'localhost' IDENTIFIED BY 'fruteria123';
GRANT ALL PRIVILEGES ON fruteria.* TO 'fruteria'@'localhost';
FLUSH PRIVILEGES;
