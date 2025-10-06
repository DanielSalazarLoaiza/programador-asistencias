-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 26-04-2025 a las 00:10:04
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
-- Base de datos: `programador_asistencias`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ambientes`
--

CREATE TABLE `ambientes` (
  `id` int(11) NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `id_centro` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `ambientes`
--

INSERT INTO `ambientes` (`id`, `nombre`, `id_centro`) VALUES
(1, 'Ambiente de Formación Agropecuaria', 5),
(2, 'Ambiente de Formación Pecuaria', 1),
(3, 'Ambiente de Formación Comercial', 1),
(4, 'Ambiente de Formación Industrial', 4),
(5, 'Ambiente de Formación en Automatización', 5),
(6, 'Ambiente de Formación en Procesos Industriales', 4),
(7, 'Ambiente de Formación en Construcción', 1),
(8, 'Ambiente de Innovación Tecnológica', 4);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `aprendices`
--

CREATE TABLE `aprendices` (
  `id` int(11) NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `correo` varchar(255) NOT NULL,
  `id_grupo` int(11) DEFAULT NULL,
  `contraseña` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `aprendices`
--

INSERT INTO `aprendices` (`id`, `nombre`, `correo`, `id_grupo`, `contraseña`) VALUES
(1, 'Carlos Martínez', 'c.martinez@example.com', 1, ''),
(2, 'Ana López', 'a.lopez@example.com', 2, ''),
(3, 'Luis Rojas', 'l.rojas@example.com', 3, ''),
(4, 'Sofía Giraldo', 's.giraldo@example.com', 1, ''),
(5, 'Pedro Vélez', 'p.velez@example.com', 4, ''),
(6, 'Marta Díaz', 'm.diaz@example.com', 5, ''),
(7, 'aprendiz', 'aprendiz@gmail.com', 4, '$2y$10$q5ddXqjPFXzWyZa/Ml3cTuGFctvNq2QJ9cNDGwXxMGPc6QD9Rrso2');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `asistencias`
--

CREATE TABLE `asistencias` (
  `id` int(11) NOT NULL,
  `id_clase` int(11) DEFAULT NULL,
  `id_aprendiz` int(11) DEFAULT NULL,
  `asistencia` tinyint(1) DEFAULT NULL,
  `estado` enum('presente','ausente') DEFAULT NULL,
  `horas_asistencia` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `asistencias`
--

INSERT INTO `asistencias` (`id`, `id_clase`, `id_aprendiz`, `asistencia`, `estado`, `horas_asistencia`) VALUES
(1, 14, 1, 1, NULL, 5),
(2, 14, 4, 1, NULL, 5);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `centros`
--

CREATE TABLE `centros` (
  `id` int(11) NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `id_regional` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `centros`
--

INSERT INTO `centros` (`id`, `nombre`, `id_regional`) VALUES
(1, 'Región Norte', 1),
(2, 'Región Sur', 2),
(3, 'Región Este', 3),
(4, 'Región Oeste', 4),
(5, 'Región Central', 10);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `clases`
--

CREATE TABLE `clases` (
  `id` int(11) NOT NULL,
  `fecha` date NOT NULL,
  `dia_semana` varchar(20) DEFAULT NULL,
  `hora_inicio` time NOT NULL,
  `hora_fin` time NOT NULL,
  `id_ambiente` int(11) DEFAULT NULL,
  `id_instructor` int(11) DEFAULT NULL,
  `id_grupo` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `clases`
--

INSERT INTO `clases` (`id`, `fecha`, `dia_semana`, `hora_inicio`, `hora_fin`, `id_ambiente`, `id_instructor`, `id_grupo`) VALUES
(1, '2024-05-20', 'Lunes', '08:00:00', '10:00:00', 1, 1, 1),
(2, '2024-05-20', 'Lunes', '10:30:00', '12:30:00', 1, 2, 2),
(3, '2024-05-21', 'Lunes', '14:00:00', '16:00:00', 2, 3, 3),
(4, '2024-05-22', 'Lunes', '09:00:00', '11:00:00', 3, 4, 1),
(5, '2024-05-23', 'Lunes', '16:00:00', '18:00:00', 1, 5, 4),
(13, '2025-04-26', 'Sábado', '13:00:00', '16:15:00', 1, 6, 2),
(14, '2025-04-23', 'Miércoles', '12:20:00', '13:20:00', 1, 6, 1),
(15, '2025-04-03', 'Jueves', '15:58:00', '17:00:00', 8, 6, 2),
(16, '2025-04-07', 'Lunes', '15:30:00', '16:00:00', 3, 6, 2);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `grupos`
--

CREATE TABLE `grupos` (
  `id` int(11) NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `id_programa` int(11) DEFAULT NULL,
  `numero_ficha` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `grupos`
--

INSERT INTO `grupos` (`id`, `nombre`, `id_programa`, `numero_ficha`) VALUES
(1, 'ADSO-2025-01', 1, '2873707'),
(2, 'ADSO-2025-02', 1, '2873707'),
(3, 'Contabilidad-2025-01', 2, '2873707'),
(4, 'Contabilidad-2025-02', 2, '2873707'),
(5, 'Inglés-2025-01', 3, '2873707'),
(6, 'Inglés-2025-02', 3, '2873707');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `instructores`
--

CREATE TABLE `instructores` (
  `id` int(11) NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `correo` varchar(255) NOT NULL,
  `id_centro` int(11) DEFAULT NULL,
  `contraseña` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `instructores`
--

INSERT INTO `instructores` (`id`, `nombre`, `correo`, `id_centro`, `contraseña`) VALUES
(1, 'Juan Morales', 'j.morales@academia.edu', 1, ''),
(2, 'Laura Vélez', 'l.velez@academia.edu', 2, ''),
(3, 'Carlos Rojas', 'c.rojas@academia.edu', 1, ''),
(4, 'Ana Gutiérrez', 'a.gutierrez@academia.edu', 1, ''),
(5, 'Diego Sánchez', 'd.sanchez@academia.edu', 2, ''),
(6, 'instru', 'instru@gmail.com', 1, '$2y$10$jiW8vIQJmHDhPSelw8kXXeHg1g.gCyfp1RR8RSL1bhLU8B4pL6xuO'),
(7, 'geraldine', 'gvg@gmail.com', 5, '');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `programas`
--

CREATE TABLE `programas` (
  `id` int(11) NOT NULL,
  `nombre` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `programas`
--

INSERT INTO `programas` (`id`, `nombre`) VALUES
(1, 'ADSO - Análisis y Desarrollo de Software'),
(2, 'Contabilidad y Finanzas'),
(3, 'Inglés para el Trabajo'),
(4, 'Mantenimiento de Computadores'),
(5, 'Seguridad y Salud en el Trabajo'),
(6, 'Diseño Gráfico Digital');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `regionales`
--

CREATE TABLE `regionales` (
  `id` int(11) NOT NULL,
  `nombre` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `regionales`
--

INSERT INTO `regionales` (`id`, `nombre`) VALUES
(1, 'Región Norte'),
(2, 'Región Sur'),
(3, 'Región Este'),
(4, 'Región Oeste'),
(10, 'dorada');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `roles`
--

CREATE TABLE `roles` (
  `id` int(11) NOT NULL,
  `nombre` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `roles`
--

INSERT INTO `roles` (`id`, `nombre`) VALUES
(1, 'Administrador'),
(2, 'Instructor'),
(3, 'Aprendiz'),
(4, 'Coordinador');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `correo` varchar(255) NOT NULL,
  `contraseña` varchar(255) NOT NULL,
  `id_rol` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `nombre`, `correo`, `contraseña`, `id_rol`) VALUES
(1, 'admin', 'admin@gmail.com', '$2y$10$3ugNE3K/UCclmleftnoY1OxX3ey7RasquUs55h19O.YHXpUng2r7i', 1),
(3, 'instru', 'instru@gmail.com', '$2y$10$jiW8vIQJmHDhPSelw8kXXeHg1g.gCyfp1RR8RSL1bhLU8B4pL6xuO', 2),
(4, 'aprendiz', 'aprendiz@gmail.com', '$2y$10$q5ddXqjPFXzWyZa/Ml3cTuGFctvNq2QJ9cNDGwXxMGPc6QD9Rrso2', 3);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `ambientes`
--
ALTER TABLE `ambientes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_centro` (`id_centro`);

--
-- Indices de la tabla `aprendices`
--
ALTER TABLE `aprendices`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_aprendices_grupo` (`id_grupo`);

--
-- Indices de la tabla `asistencias`
--
ALTER TABLE `asistencias`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_clase` (`id_clase`),
  ADD KEY `id_aprendiz` (`id_aprendiz`);

--
-- Indices de la tabla `centros`
--
ALTER TABLE `centros`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_regional` (`id_regional`);

--
-- Indices de la tabla `clases`
--
ALTER TABLE `clases`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_ambiente` (`id_ambiente`),
  ADD KEY `id_instructor` (`id_instructor`),
  ADD KEY `id_grupo` (`id_grupo`);

--
-- Indices de la tabla `grupos`
--
ALTER TABLE `grupos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_programa` (`id_programa`);

--
-- Indices de la tabla `instructores`
--
ALTER TABLE `instructores`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_centro` (`id_centro`);

--
-- Indices de la tabla `programas`
--
ALTER TABLE `programas`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `regionales`
--
ALTER TABLE `regionales`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_rol` (`id_rol`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `ambientes`
--
ALTER TABLE `ambientes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `aprendices`
--
ALTER TABLE `aprendices`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `asistencias`
--
ALTER TABLE `asistencias`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `centros`
--
ALTER TABLE `centros`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `clases`
--
ALTER TABLE `clases`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT de la tabla `grupos`
--
ALTER TABLE `grupos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `instructores`
--
ALTER TABLE `instructores`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `programas`
--
ALTER TABLE `programas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `regionales`
--
ALTER TABLE `regionales`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT de la tabla `roles`
--
ALTER TABLE `roles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `ambientes`
--
ALTER TABLE `ambientes`
  ADD CONSTRAINT `ambientes_ibfk_1` FOREIGN KEY (`id_centro`) REFERENCES `centros` (`id`);

--
-- Filtros para la tabla `aprendices`
--
ALTER TABLE `aprendices`
  ADD CONSTRAINT `fk_aprendices_grupo` FOREIGN KEY (`id_grupo`) REFERENCES `grupos` (`id`);

--
-- Filtros para la tabla `asistencias`
--
ALTER TABLE `asistencias`
  ADD CONSTRAINT `asistencias_ibfk_1` FOREIGN KEY (`id_clase`) REFERENCES `clases` (`id`),
  ADD CONSTRAINT `asistencias_ibfk_2` FOREIGN KEY (`id_aprendiz`) REFERENCES `aprendices` (`id`);

--
-- Filtros para la tabla `centros`
--
ALTER TABLE `centros`
  ADD CONSTRAINT `centros_ibfk_1` FOREIGN KEY (`id_regional`) REFERENCES `regionales` (`id`);

--
-- Filtros para la tabla `clases`
--
ALTER TABLE `clases`
  ADD CONSTRAINT `clases_ibfk_1` FOREIGN KEY (`id_ambiente`) REFERENCES `ambientes` (`id`),
  ADD CONSTRAINT `clases_ibfk_2` FOREIGN KEY (`id_instructor`) REFERENCES `instructores` (`id`),
  ADD CONSTRAINT `clases_ibfk_3` FOREIGN KEY (`id_grupo`) REFERENCES `grupos` (`id`);

--
-- Filtros para la tabla `grupos`
--
ALTER TABLE `grupos`
  ADD CONSTRAINT `grupos_ibfk_1` FOREIGN KEY (`id_programa`) REFERENCES `programas` (`id`);

--
-- Filtros para la tabla `instructores`
--
ALTER TABLE `instructores`
  ADD CONSTRAINT `instructores_ibfk_1` FOREIGN KEY (`id_centro`) REFERENCES `centros` (`id`);

--
-- Filtros para la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD CONSTRAINT `usuarios_ibfk_1` FOREIGN KEY (`id_rol`) REFERENCES `roles` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
