-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Servidor: BD
-- Tiempo de generación: 15-12-2026 a las 20:44:34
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
-- Estructura de tabla para la tabla `acl_roles`
--

CREATE TABLE `acl_roles` (
  `cod_acl_role` int NOT NULL,
  `nombre` varchar(30) CHARACTER SET utf8mb3 COLLATE utf8mb3_spanish2_ci NOT NULL,
  `perm1` tinyint(1) NOT NULL DEFAULT '0',
  `perm2` tinyint(1) NOT NULL DEFAULT '0',
  `perm3` tinyint(1) NOT NULL DEFAULT '0',
  `perm4` tinyint(1) NOT NULL DEFAULT '0',
  `perm5` tinyint(1) NOT NULL DEFAULT '0',
  `perm6` tinyint(1) NOT NULL DEFAULT '0',
  `perm7` tinyint(1) NOT NULL DEFAULT '0',
  `perm8` tinyint(1) NOT NULL DEFAULT '0',
  `perm9` tinyint(1) NOT NULL DEFAULT '0',
  `perm10` tinyint(1) NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish2_ci;

--
-- Volcado de datos para la tabla `acl_roles`
--

INSERT INTO `acl_roles` (`cod_acl_role`, `nombre`, `perm1`, `perm2`, `perm3`, `perm4`, `perm5`, `perm6`, `perm7`, `perm8`, `perm9`, `perm10`) VALUES
(1, 'normales', 0, 0, 0, 0, 0, 0, 0, 0, 0, 0),
(2, 'profesores', 1, 1, 0, 0, 0, 0, 0, 0, 0, 0),
(3, 'administradores', 1, 1, 1, 0, 0, 0, 0, 0, 0, 0);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `acl_usuarios`
--

CREATE TABLE `acl_usuarios` (
  `cod_acl_usuario` int NOT NULL,
  `nick` varchar(50) CHARACTER SET utf8mb3 COLLATE utf8mb3_spanish2_ci NOT NULL,
  `nombre` varchar(50) CHARACTER SET utf8mb3 COLLATE utf8mb3_spanish2_ci NOT NULL DEFAULT '',
  `contrasenia` varchar(64) CHARACTER SET utf8mb3 COLLATE utf8mb3_spanish2_ci NOT NULL,
  `cod_acl_role` int NOT NULL,
  `borrado` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish2_ci;

--
-- Volcado de datos para la tabla `acl_usuarios`
--

INSERT INTO `acl_usuarios` (`cod_acl_usuario`, `nick`, `nombre`, `contrasenia`, `cod_acl_role`, `borrado`) VALUES
(1, 'alumno', 'Alumno', '5db666db9ad3533dfccc02c559f493ecfe8c76d4', 1, 1),
(2, 'profesor', 'Profesor', 'e899fa84efb4cf96bd0a0418f6226ad3ebb3bc9a', 2, 0),
(3, 'noemi', 'Noemí Parejo', '9efb7c4097177f135622963513e2488cdad67d28', 3, 0),
(4, 'nania', 'EncarniNo', '2c046e1d6cc9099fc141ebf8586bed581b653fef', 2, 0),
(5, 'noenoenoe2', 'noenoenoe2', '7b52009b64fd0a2a49e6d8a939753077792b0554', 2, 0),
(6, 'vicente', 'Vicente', 'd08e44b51cf90c81cbec166bb24d43f4374dd612', 2, 0),
(7, 'lucas', 'Lucas', '5dc35fa9b5181cf374d77ada02f42716f255ae42', 1, 0),
(8, 'admin', 'admin', '4aeb195cd69ed93520b9b4129636264e0cdc0153', 3, 0);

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
(1, 'alopezr', 'Alejandro López Rivas', '12345678Z', 'Calle Granada 21', 'Málaga', 'Málaga', '29015', '1999-02-08', 1, ''),
(2, 'cvega', 'Carmen Vega Salinas', '23456789D', 'Avenida de Europa 14', 'Torremolinos', 'Málaga', '29620', '1994-10-17', 0, ''),
(3, 'ftorres', 'Francisco Torres Medina', '34567890V', 'Calle Nueva 6', 'Huelva', 'Huelva', '21001', '1979-06-29', 0, ''),
(4, 'imunoz', 'Isabel Muñoz Peña', '45678901G', 'Paseo de Sevilla 33', 'Huelva', 'Huelvaaa', '21003', '1980-12-03', 1, ''),
(5, 'rbenitez', 'Rafael Benítez Luna', '56789012B', 'Calle Rosario 11', 'Jaénnnnnn', 'Jaén', '23001', '1992-04-21', 0, ''),
(6, 'tcabrera', 'Teresa Cabrera Frías', '67890123B', 'Calle Maestra 48', 'Úbeda', 'Jaén', '23400', '1975-09-13', 0, ''),
(7, 'mgil', 'Miguel Gil Arroyo', '78901234X', 'Avenida del Mar 900', 'Fuengirolaaa', 'Málaga', '29640', '2000-01-19', 0, ''),
(8, 'lordonez', 'Lucía Ordóñez Parra', '89012345E', 'Calle Estación 4', 'Antequera', 'Málaga', '29200', NULL, 1, ''),
(9, 'jcastro', 'Jorge Castro Herrera', '90123456A', 'Plaza del Ayuntamiento 1', 'Almería', 'Almería', '04003', '1983-07-05', 0, ''),
(10, 'pdomingo', 'Patricia Domingo Ríos', '01234567L', 'Calle Reyes Católicos 27', 'El Ejido', 'Almería', '04700', '1997-03-30', 1, ''),
(11, 'hmarin', 'Hugo Marín Duran', '11223344B', 'Camino Viejo 15', 'Estepona', 'Málaga', '29680', '1990-11-24', 1, ''),
(12, 'sbravo', 'Silvia Bravo Expósito', '22334455Y', 'Calle Cánovas 36', 'Cádiz', 'Cádiz', '11004', '1984-08-12', 0, ''),
(13, 'noe', 'Noem', '12345678D', 'Calle Carrera 12', 'Mollina', 'Málaga', '29532', '2003-02-12', 0, 'images.png'),
(16, 'noem', 'noemi', '12345678D', 'Calle Carrera 12', 'Mollina', 'Málaga', '29532', '2003-02-12', 0, 'oCvFfhQJPAxnqdXRxNJ'),
(18, 'noemii', 'noemi', '12345678D', 'Calle Carrera 12', 'Mollina', 'Málaga', '29532', '2003-02-12', 0, 'BFAIqRBvQFnbpTomsNkb'),
(19, 'dav', 'DAVID', '12345678D', 'Calle Carrera 12', 'Mollina', 'Málaga', '29532', '2003-02-12', 0, 'PMCpBFjgPLrlpwuckxOz'),
(20, 'javi', 'Javier', '12345678D', 'Calle Carrera 12', 'Mollina', 'Málaga', '29532', '2006-02-12', 0, 'ncuobXDGHCHHyLYHWFbr'),
(21, 'javilonche', 'Javilón', '12345678D', 'Calle Carrera 12', 'Mollina', 'Málaga', '29532', '2003-02-12', 0, 'opZqnddqgAskZRqgqHsB'),
(23, 'Davi', 'Davide', '12345678D', 'Calle Carrera 12', 'Mollina', 'Málaga', '29532', '2003-02-12', 0, 'OdbGtcRlCDgVEhHEMNAR'),
(24, 'noemnoem', 'pepe', '12345678D', 'Calle Carrera 12', 'Mollina', 'Málaga', '29532', '2003-02-12', 0, 'ucenkFQnvIUKQyfroLOcjpg'),
(25, 'noemiii', 'pepepe', '12345678D', 'Calle Carrera 12', 'Mollina', 'Málaga', '29532', '2003-02-12', 0, 'JKZrrScDBaBMTILhaROl.jpg'),
(26, 'nnolenoe', 'nbeineieaaaaaaa', '12345678A', 'Calle Carrera 13', 'Cuevas de San Marcos', 'Málaga', '29210', '2026-12-15', 0, 'KHMdQmaIhUplgcdyquwM.jpg'),
(27, 'Enrique', 'Enrique Mora Moral', '12345678B', 'Calle Carrera 12', 'Archidona', 'Málaga', '21321', '1965-01-19', 0, 'XFWlZutDqPHOcGtRoSPA.jpg'),
(29, 'deivid', 'David Valverde', '12345678V', 'Calle Granada 21', 'Cuevas de San Marcos', 'Málaga', '29210', '2006-04-03', 0, 'xUqLLZJJDXqaGAvLuaTA.png'),
(31, 'Nani', 'Encarni', '45678901G', 'Calle Carrera 12', 'Mollina', 'Málaga', '29532', '1990-08-02', 0, 'images.png'),
(34, 'Nania', 'EncarniNo', '45678901G', 'Calle Carrera 12', 'Mollina', 'Málaga', '29532', '1990-08-02', 0, 'images.png'),
(36, 'Naniaa', 'EncarniNoe', '45678901G', 'Calle Carrera 12', 'Mollina', 'Málaga', '29532', '1990-08-02', 0, 'images.png'),
(37, 'noemnoemi', 'noenoenoe', '12345678D', 'Calle Carrera 12', 'Mollina', 'Málaga', '29532', '2003-02-12', 0, 'images.png'),
(38, 'noenoenoe', 'noenoenoe', '12345678A', 'Calle Carrera 12', 'Málaga', 'Málaga', '29015', '2003-02-12', 0, 'images.png'),
(40, 'noenoenoe2', 'noenoenoe2', '12345678A', 'Calle Carrera 12', 'Málaga', 'Málaga', '29015', '2003-02-12', 0, 'images.png'),
(41, 'vicente', 'Vicente', '12345678D', 'Calle Carrera 12', 'Antequera', 'Málaga', '29200', '2003-02-12', 0, 'images.png'),
(42, 'lucas', 'Lucas', '45678901G', 'Avenida del Mar 967', 'Mollina', 'Málaga', '29640', '1990-08-02', 0, 'images.png'),
(43, 'admin', 'admin', '12345678D', 'Paseo de Sevilla 33', 'Málaga', 'Málaga', '29640', '2003-02-12', 0, 'images.png');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `acl_roles`
--
ALTER TABLE `acl_roles`
  ADD PRIMARY KEY (`cod_acl_role`),
  ADD UNIQUE KEY `nombre` (`nombre`);

--
-- Indices de la tabla `acl_usuarios`
--
ALTER TABLE `acl_usuarios`
  ADD PRIMARY KEY (`cod_acl_usuario`),
  ADD UNIQUE KEY `uq_acl_roles_1` (`nick`),
  ADD KEY `cod_acl_role` (`cod_acl_role`);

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
-- AUTO_INCREMENT de la tabla `acl_roles`
--
ALTER TABLE `acl_roles`
  MODIFY `cod_acl_role` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `acl_usuarios`
--
ALTER TABLE `acl_usuarios`
  MODIFY `cod_acl_usuario` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `cod_usuario` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `acl_usuarios`
--
ALTER TABLE `acl_usuarios`
  ADD CONSTRAINT `fk_acl_roles_1` FOREIGN KEY (`cod_acl_role`) REFERENCES `acl_roles` (`cod_acl_role`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
