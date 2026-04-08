CREATE DATABASE sistema_nomina;
USE sistema_nomina;

CREATE TABLE empleados (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50),
    apellido VARCHAR(50),
    fecha_ingreso DATE,
    departamento VARCHAR(50)
);

CREATE TABLE salarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    anio INT,
    mes INT,
    id_empleado INT,
    salario_reportado DECIMAL(10,2),
    FOREIGN KEY (id_empleado) REFERENCES empleados(id)
);

INSERT INTO empleados (nombre, apellido, fecha_ingreso, departamento) VALUES
('Juan','Perez','2022-01-10','Ventas'),
('Maria','Lopez','2021-03-15','RRHH'),
('Carlos','Gomez','2020-06-20','IT'),
('Ana','Martinez','2023-02-01','Marketing'),
('Luis','Ramirez','2019-08-12','Finanzas'),
('Sofia','Hernandez','2022-11-05','Ventas'),
('Pedro','Castro','2021-07-30','IT'),
('Laura','Mora','2020-09-18','RRHH'),
('Jorge','Vargas','2018-05-25','Finanzas'),
('Elena','Rojas','2023-01-10','Marketing');


INSERT INTO salarios (anio, mes, id_empleado, salario_reportado) VALUES

(2025,1,2,600000),(2025,2,2,600000),(2025,3,2,600000),
(2025,1,3,700000),(2025,2,3,700000),(2025,3,3,700000),
(2025,1,4,800000),(2025,2,4,800000),(2025,3,4,700000),
(2025,1,5,900000),(2025,2,5,700000),(2025,3,5,900000),
(2025,1,6,900000),(2025,2,6,700000),(2025,3,6,900000),
(2025,1,7,1000000),(2025,2,7,1000000),(2025,3,7,1000000),
(2025,1,8,500000),(2025,2,8,500000),(2025,3,8,500000),
(2025,1,9,500000),(2025,2,9,500000),(2025,3,9,500000),
(2025,1,10,500000),(2025,2,10,500000),(2025,3,10,500000);