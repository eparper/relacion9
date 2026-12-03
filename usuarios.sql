-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Servidor: BD
-- Tiempo de generación: 03-12-2026 a las 08:22:29
-- Versión del servidor: 26.10.0
-- Versión de PHP: 8.3.37

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `relacion9`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `cod_usuario` int NOT NULL,
  `nick` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish2_ci NOT NULL,
  `nombre` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish2_ci NOT NULL DEFAULT '',
  `nif` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish2_ci NOT NULL DEFAULT '',
  `direccion` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish2_ci NOT NULL DEFAULT '',
  `poblacion` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish2_ci NOT NULL DEFAULT '',
  `provincia` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish2_ci NOT NULL DEFAULT '',
  `cp` varchar(5) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish2_ci NOT NULL DEFAULT '00000',
  `fecha_nacimiento` date DEFAULT NULL,
  `borrado` tinyint(1) NOT NULL DEFAULT '0',
  `foto` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish2_ci NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish2_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`cod_usuario`, `nick`, `nombre`, `nif`, `direccion`, `poblacion`, `provincia`, `cp`, `fecha_nacimiento`, `borrado`, `foto`) VALUES
(1, 'alopezr', 'Alejandro López Rivas', '12345678Z', 'Calle Granada 21', 'Málaga', 'Málaga', '29015', '1989-02-08', 0, ''),
(2, 'cvega', 'Carmen Vega Salinas', '23456789D', 'Avenida de Europa 14', 'Torremolinos', 'Málaga', '29620', '1994-10-17', 0, ''),
(3, 'ftorres', 'Francisco Torres Medina', '34567890V', 'Calle Nueva 6', 'Huelva', 'Huelva', '21001', '1979-06-29', 0, ''),
(4, 'imunoz', 'Isabel Muñoz Peña', '45678901G', 'Paseo de Sevilla 33', 'Huelva', 'Huelva', '21003', '1986-12-03', 1, ''),
(5, 'rbenitez', 'Rafael Benítez Luna', '56789012B', 'Calle Rosario 11', 'Jaén', 'Jaén', '23001', '1992-04-21', 0, ''),
(6, 'tcabrera', 'Teresa Cabrera Frías', '67890123B', 'Calle Maestra 48', 'Úbeda', 'Jaén', '23400', '1975-09-13', 0, ''),
(7, 'mgil', 'Miguel Gil Arroyo', '78901234X', 'Avenida del Mar 90', 'Fuengirola', 'Málaga', '29640', '2001-01-19', 0, ''),
(8, 'lordonez', 'Lucía Ordóñez Parra', '89012345E', 'Calle Estación 4', 'Antequera', 'Málaga', '29200', NULL, 1, ''),
(9, 'jcastro', 'Jorge Castro Herrera', '90123456A', 'Plaza del Ayuntamiento 1', 'Almería', 'Almería', '04003', '1983-07-05', 0, ''),
(10, 'pdomingo', 'Patricia Domingo Ríos', '01234567L', 'Calle Reyes Católicos 27', 'El Ejido', 'Almería', '04700', '1997-03-30', 0, ''),
(11, 'hmarin', 'Hugo Marín Duran', '11223344B', 'Camino Viejo 15', 'Estepona', 'Málaga', '29680', '1990-11-24', 1, ''),
(12, 'sbravo', 'Silvia Bravo Expósito', '22334455Y', 'Calle Cánovas 36', 'Cádiz', 'Cádiz', '11004', '1984-08-12', 0, '');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`cod_usuario`),
  ADD UNIQUE KEY `nick` (`nick`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `cod_usuario` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
