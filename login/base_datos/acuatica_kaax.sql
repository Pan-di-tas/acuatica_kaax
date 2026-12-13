-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 10-12-2026 a las 20:16:16
-- Versión del servidor: 10.11.16-MariaDB
-- Versión de PHP: 8.5.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `acuatica_kaax`
--

CREATE DATABASE IF NOT EXISTS `acuatica_kaax` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `acuatica_kaax`;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `inscripciones`
--

CREATE TABLE `inscripciones` (
  `id_inscripcion` int(11) NOT NULL,
  `nombre_tutor` varchar(150) DEFAULT NULL,
  `direccion` varchar(255) DEFAULT NULL,
  `telefono` varchar(15) DEFAULT NULL,
  `nivel_curso` varchar(100) DEFAULT NULL,
  `nombre_estudiante` varchar(150) DEFAULT NULL,
  `sexo` varchar(20) DEFAULT NULL,
  `edad` int(11) DEFAULT NULL,
  `alergias` text DEFAULT NULL,
  `recibo` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `inscripciones`
--

INSERT INTO `inscripciones` (`id_inscripcion`, `nombre_tutor`, `direccion`, `telefono`, `nivel_curso`, `nombre_estudiante`, `sexo`, `edad`, `alergias`, `recibo`) VALUES
(2, 'Abdiel', 'calle 112', '9992764548', 'Principiante', 'Cristiano Maluma CR7', 'Masculino', 10, 'Ninguna', 'recibos/20261209152619-15a5325dc3217bd8-comprobante de pago.jpeg'),
(3, 'Juan Manuel Messi GOAT', '121 #743ñ', '1231231213', 'Principiante', 'Leo Manuel Messi JR', 'Masculino', 20, 'al futbol', 'recibos/20261209174115-fd77b2e92347868f-comprobante de pago_principiante.jpeg'),
(4, 'Pepito', 'calle 2000', '1231231123', 'Avanzado', 'Messi Maradona Maluma Mamarre', 'Masculino', 40, 'Bañarse', 'recibos/20261209175512-5c5a683a791e5142-comprobante de pago.pdf'),
(5, 'Pepito', 'calle 2000', '1231231123', 'Matronatación', 'Messi Maradona Maluma Mamarre', 'Masculino', 0, 'no', 'recibos/20261209192932-0e8b0ba7f89c3f77-comprobante de pago.pdf'),
(6, 'Pruebaaa', '1231', '1234567890', 'Avanzado', 'pablo', 'Masculino', 20, 'No', 'recibos/20261209195432-5c8a047e027a6cda-comprobante de pago.jpeg'),
(7, 'Pruebaaa', '1231', '1234567890', 'Principiante', 'pablo', 'Masculino', 20, '', 'recibos/20261209210003-035cc31dbc4799a7-comprobante de pago.pdf'),
(8, 'Popote', 'calle 3000', '1112344556', 'Intermedio', 'Bad Bunny Balotelli Babalú', 'Masculino', 25, '', 'recibos/20261209232815-1fbc4f05fd3bb0a5-comprobante de pago_principiante.jpeg'),
(9, 'Shakira', '12765 juan pablo', '1234567890', 'Principiante', 'Shakira Shrek Shishigang', 'Femenino', 39, '', 'recibos/20261209233115-02aac9b4453ea470-comprobante de pago_principiante.jpeg');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id_usuario` int(11) NOT NULL,
  `usuario` varchar(100) DEFAULT NULL,
  `contrasena` varchar(50) DEFAULT NULL,
  `tipo` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id_usuario`, `usuario`, `contrasena`, `tipo`) VALUES
(1, 'admin', '1234', 'Administrador'),
(2, 'abdiel', '1234', 'Administrador'),
(3, 'Prueba', '4321', 'Instructor');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `inscripciones`
--
ALTER TABLE `inscripciones`
  ADD PRIMARY KEY (`id_inscripcion`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id_usuario`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `inscripciones`
--
ALTER TABLE `inscripciones`
  MODIFY `id_inscripcion` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
