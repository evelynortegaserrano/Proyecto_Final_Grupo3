-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 02-12-2026 a las 20:23:40
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `autolote`
--

CREATE DATABASE IF NOT EXISTS `autolote` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `autolote`;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `autos`
--

CREATE TABLE `autos` (
  `id` int(11) NOT NULL,
  `marca` varchar(50) NOT NULL,
  `modelo` varchar(50) NOT NULL,
  `año` int(11) NOT NULL,
  `tipo` varchar(30) NOT NULL,
  `transmision` varchar(20) NOT NULL,
  `combustible` varchar(20) NOT NULL,
  `condicion` varchar(10) NOT NULL,
  `kilometraje` int(11) NOT NULL,
  `color` varchar(30) NOT NULL,
  `precio` decimal(10,2) NOT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `descripcion` text DEFAULT NULL,
  `estado` varchar(20) DEFAULT 'Disponible',
  `activo` tinyint(1) DEFAULT 1,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `autos`
--

INSERT INTO `autos` (`id`, `marca`, `modelo`, `año`, `tipo`, `transmision`, `combustible`, `condicion`, `kilometraje`, `color`, `precio`, `foto`, `descripcion`, `estado`, `activo`, `fecha_registro`) VALUES
(1, 'Toyota', 'Hilux', 2018, 'Pickup', 'Manual', 'Diésel', 'Usado', 85000, 'Azul', 520000.00, 'img/hilux.jpg', 'Doble cabina 4x4, ideal para trabajo y viaje.', 'Disponible', 1, '2026-12-01 02:49:39'),
(2, 'Honda', 'Civic', 2017, 'Sedán', 'Automática', 'Gasolina', 'Usado', 92000, 'Plateado', 310000.00, 'img/civic.jpg', 'Económico, cómodo y con mantenimiento al día.', 'Apartado', 1, '2026-12-01 02:49:39'),
(3, 'Nissan', 'Frontier', 2019, 'Pickup', 'Manual', 'Diésel', 'Usado', 64000, 'Gris oscuro', 480000.00, 'img/frontier.jpg', 'Pickup resistente, llantas nuevas.', 'Apartado', 1, '2026-12-01 02:49:39'),
(4, 'Hyundai', 'Tucson', 2020, 'SUV', 'Automática', 'Gasolina', 'Usado', 45000, 'Blanco', 450000.00, 'img/tucson.jpg', 'Camioneta familiar con cámara de retroceso.', 'Apartado', 1, '2026-12-01 02:49:39'),
(5, 'Kia', 'Rio', 2021, 'Sedán', 'Automática', 'Gasolina', 'Usado', 30000, 'Plateado', 280000.00, 'img/rio.jpg', 'Bajo consumo, perfecto para ciudad.', 'Vendido', 1, '2026-12-01 02:49:39'),
(6, 'Mitsubishi', 'L200', 2016, 'Pickup', 'Manual', 'Diésel', 'Usado', 110000, 'Plateado', 390000.00, 'img/l200.jpg', 'Motor en excelente estado.', 'Disponible', 1, '2026-12-01 02:49:39'),
(7, 'Toyota', 'Corolla', 2026, 'Sedán', 'Automática', 'Gasolina', 'Nuevo', 0, 'Negro', 650000.00, 'img/corolla.jpg', 'Cero kilómetros, garantía de agencia.', 'Apartado', 1, '2026-12-01 02:49:39'),
(8, 'Mazda', 'CX-5', 2026, 'SUV', 'Automática', 'Gasolina', 'Nuevo', 0, 'Rojo', 890000.00, 'img/cx5.jpg', 'Diseño moderno y tecnología de seguridad.', 'Disponible', 1, '2026-12-01 02:49:39'),
(9, 'Suzuki', 'Swift', 2025, 'Hatchback', 'Manual', 'Gasolina', 'Nuevo', 0, 'Azul', 330000.00, 'img/swift.jpg', 'Compacto, ágil y económico.', 'Disponible', 1, '2026-12-01 02:49:39'),
(10, 'Ford', 'Ranger', 2022, 'Pickup', 'Automática', 'Diésel', 'Usado', 38000, 'Negro', 720000.00, 'img/ranger.jpg', 'Versión XLT, como nueva.', 'Vendido', 1, '2026-12-01 02:49:39'),
(11, 'Toyota', 'RAV4', 2024, 'SUV', 'Automática', 'Gasolina', 'Nuevo', 0, 'Blanco', 980000.00, 'img/rav4.jpg', 'Amplia, segura y con tecnología moderna.', 'Disponible', 1, '2026-12-01 02:49:39'),
(12, 'Chevrolet', 'Spark', 2019, 'Hatchback', 'Manual', 'Gasolina', 'Usado', 70000, 'Naranja', 180000.00, 'img/spark.jpg', 'Ideal como primer carro, fácil de estacionar.', 'Apartado', 1, '2026-12-01 02:49:39'),
(13, 'Nissan', 'Versa', 2023, 'Sedán', 'Automática', 'Gasolina', 'Usado', 22000, 'Negro', 360000.00, 'img/versa.jpg', 'Poco kilometraje, un solo dueño.', 'Disponible', 1, '2026-12-01 02:49:39'),
(14, 'Isuzu', 'D-Max', 2021, 'Pickup', 'Manual', 'Diésel', 'Usado', 55000, 'Plateado', 560000.00, 'img/dmax.jpg', 'Fuerte para carga, 4x4.', 'Disponible', 1, '2026-12-01 02:49:39'),
(15, 'Kia', 'Sportage', 2025, 'SUV', 'Automática', 'Gasolina', 'Nuevo', 0, 'Gris oscuro', 820000.00, 'img/sportage.jpg', 'Pantalla táctil y sensores de parqueo.', 'Disponible', 1, '2026-12-01 02:49:39'),
(16, 'Volkswagen', 'Jetta', 2018, 'Sedán', 'Automática', 'Gasolina', 'Usado', 78000, 'Negro', 300000.00, 'img/jetta.jpg', 'Elegante y cómodo para viajes largos.', 'Disponible', 1, '2026-12-01 02:49:39'),
(17, 'Toyota', 'Prado', 2015, 'SUV', 'Automática', 'Diésel', 'Usado', 140000, 'Blanco', 750000.00, 'img/prado.jpg', 'Camioneta grande, 7 pasajeros.', 'Disponible', 1, '2026-12-01 02:49:39'),
(18, 'Honda', 'CR-V', 2017, 'SUV', 'Automática', 'Gasolina', 'Usado', 98000, 'Rojo', 400000.00, 'img/crv.jpg', 'Camioneta familiar espaciosa, motor confiable y de bajo consumo.', 'Disponible', 1, '2026-12-01 02:49:39');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `solicitudes`
--

CREATE TABLE `solicitudes` (
  `id` int(11) NOT NULL,
  `codigo` varchar(20) NOT NULL,
  `auto_id` int(11) NOT NULL,
  `cliente` varchar(100) NOT NULL,
  `telefono` varchar(20) NOT NULL,
  `correo` varchar(100) DEFAULT NULL,
  `mensaje` text DEFAULT NULL,
  `estado` varchar(20) DEFAULT 'Pendiente',
  `fecha` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `solicitudes`
--

INSERT INTO `solicitudes` (`id`, `codigo`, `auto_id`, `cliente`, `telefono`, `correo`, `mensaje`, `estado`, `fecha`) VALUES
(1, 'AL-1001', 3, 'Carlos Mejía', '9876-5432', 'carlos@gmail.com', 'Estoy interesado en este vehículo. ¿Tienen opciones de financiamiento?', 'Pendiente', '2026-12-01 02:49:40'),
(2, 'AL-1002', 2, 'María López', '3344-5566', 'maria@gmail.com', 'Me gustaría conocer más detalles del vehículo. ¿Está disponible para verlo el sábado?', 'Pendiente', '2026-12-01 02:49:40'),
(3, 'AL-1003', 4, 'José Rivera', '8899-1122', NULL, 'Quisiera agendar una cita para ver y probar el vehículo.', 'Pendiente', '2026-12-01 02:49:40'),
(4, 'AL-1004', 7, 'Andrea Flores', '9988-7766', 'andrea@gmail.com', '¿El vehículo todavía cuenta con garantía?', 'Aceptada', '2026-12-01 02:49:40'),
(5, 'AL-1005', 12, 'Daniel Castro', '8877-6655', NULL, 'Me gustaría saber si el precio es negociable.', 'Pendiente', '2026-12-01 02:49:40'),
(6, 'AL-1006', 14, 'Sofía Martínez', '2233-4455', 'sofia@gmail.com', '¿Puedo realizar una prueba de manejo esta semana?', 'Rechazada', '2026-12-01 02:49:40');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `autos`
--
ALTER TABLE `autos`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `solicitudes`
--
ALTER TABLE `solicitudes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `codigo` (`codigo`),
  ADD KEY `auto_id` (`auto_id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `autos`
--
ALTER TABLE `autos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT de la tabla `solicitudes`
--
ALTER TABLE `solicitudes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `solicitudes`
--
ALTER TABLE `solicitudes`
  ADD CONSTRAINT `solicitudes_ibfk_1` FOREIGN KEY (`auto_id`) REFERENCES `autos` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;