-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Servidor: mysql
-- Tiempo de generación: 07-12-2026 a las 14:33:41
-- Versión del servidor: 9.7.4
-- Versión de PHP: 8.3.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `gestion_reservas`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `horarios`
--

CREATE TABLE `horarios` (
  `id` int NOT NULL,
  `hora_inicio` time NOT NULL,
  `hora_fin` time NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `horarios`
--

INSERT INTO `horarios` (`id`, `hora_inicio`, `hora_fin`) VALUES
(1, '09:00:00', '10:30:00'),
(2, '10:30:00', '12:00:00'),
(3, '12:00:00', '13:30:00'),
(4, '16:00:00', '17:30:00'),
(5, '17:30:00', '19:00:00'),
(6, '19:00:00', '20:30:00'),
(7, '20:30:00', '22:00:00');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pistas`
--

CREATE TABLE `pistas` (
  `id` int NOT NULL,
  `nombre` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tipo_deporte` enum('padel','tenis','futbol_7','baloncesto') COLLATE utf8mb4_unicode_ci NOT NULL,
  `tipo_superficie` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `cubierta` tinyint(1) NOT NULL DEFAULT '0',
  `precio_por_hora` decimal(5,2) NOT NULL,
  `estado` enum('activa','mantenimiento','inactiva') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'activa'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `pistas`
--

INSERT INTO `pistas` (`id`, `nombre`, `tipo_deporte`, `tipo_superficie`, `cubierta`, `precio_por_hora`, `estado`) VALUES
(1, 'Pista Central Pádel', 'padel', 'Césped artificial', 1, 20.00, 'activa'),
(2, 'Pista 2 Pádel Outdoor', 'padel', 'Césped artificial', 0, 16.50, 'activa'),
(3, 'Pista Tenis Tierra Batida', 'tenis', 'Tierra batida', 0, 25.00, 'activa'),
(4, 'Pista Tenis Dura', 'tenis', 'Resina sintética', 1, 22.00, 'mantenimiento'),
(5, 'Campo Fútbol 7 Municipal', 'futbol_7', 'Césped artificial', 0, 50.00, 'activa'),
(6, 'Pista Polideportiva Baloncesto', 'baloncesto', 'Parquet', 1, 30.00, 'activa');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `proveedores`
--

CREATE TABLE `proveedores` (
  `id` int NOT NULL,
  `nombre` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `categoria` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `material` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `contacto` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `telefono` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `estado` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Activo',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `proveedores`
--

INSERT INTO `proveedores` (`id`, `nombre`, `categoria`, `material`, `contacto`, `telefono`, `estado`, `created_at`) VALUES
(1, 'PadelPro Equipment S.L.', 'Pádel', 'Palas, pelotas WPT y redes de alta resistencia', 'ventas@padelpro.es', '+34 986 111 222', 'Socio Preferente', '2026-11-11 10:28:56'),
(2, 'TenisSport Global', 'Tenis', 'Botes de bolas presurizadas y cintas de marcaje', 'pedidos@tenissport.local', '+34 986 333 444', 'Activo', '2026-11-11 10:28:56'),
(3, 'Futbol Indoor Factory', 'Fútbol Sala', 'Porterías reglamentarias, redes y balones oficiales', 'contacto@futbolindoor.es', '+34 986 555 666', 'Activo', '2026-11-11 10:28:56'),
(4, 'Iluminación y Césped S.A.', 'Mantenimiento', 'Césped sintético monofilamento y focos LED IP65', 'soporte@mantenimientodeporte.es', '+34 986 777 888', 'Proveedor Técnico', '2026-11-11 10:28:56');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `reservas`
--

CREATE TABLE `reservas` (
  `id` int NOT NULL,
  `usuario_id` int NOT NULL,
  `pista_id` int NOT NULL,
  `horario_id` int NOT NULL,
  `fecha_reserva` date NOT NULL,
  `precio_total` decimal(5,2) NOT NULL,
  `estado` enum('confirmada','completada','cancelada') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'confirmada',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `reservas`
--

INSERT INTO `reservas` (`id`, `usuario_id`, `pista_id`, `horario_id`, `fecha_reserva`, `precio_total`, `estado`, `created_at`) VALUES
(2, 2, 3, 4, '2026-10-25', 25.00, 'confirmada', '2026-10-24 13:49:58'),
(3, 3, 5, 6, '2026-10-26', 50.00, 'confirmada', '2026-10-24 13:49:58'),
(4, 4, 2, 2, '2026-10-24', 16.50, 'completada', '2026-10-24 13:49:58');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `trabajadores`
--

CREATE TABLE `trabajadores` (
  `id` int NOT NULL,
  `nombre` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `rol` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `turno` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `estado` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Activo',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `trabajadores`
--

INSERT INTO `trabajadores` (`id`, `nombre`, `email`, `rol`, `turno`, `estado`, `created_at`) VALUES
(1, 'Carlos Martinez', 'carlos@sportbooking.local', 'Recepcionista', 'Tarde', 'Activo', '2026-11-08 14:46:33'),
(2, 'Laura Martínez', 'laura@sportbooking.local', 'Entrenadora Pádel', 'Tarde', 'Activo', '2026-11-08 14:46:33'),
(3, 'David Rodríguez', 'david@sportbooking.local', 'Mantenimiento', 'Completo', 'Activo', '2026-11-08 14:46:33'),
(4, 'Ana Fernández', 'ana@sportbooking.local', 'Recepcionista', 'Tarde', 'Vacaciones', '2026-11-08 14:46:33');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int NOT NULL,
  `nombre` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `telefono` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `rol` enum('cliente','admin') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'cliente',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `nombre`, `email`, `password`, `telefono`, `rol`, `created_at`) VALUES
(1, 'Juan Pérez', 'juan@email.com', '123456', '611223344', 'cliente', '2026-10-24 13:45:42'),
(2, 'Administrador', 'admin@gestionreservas.com', 'admin', '600112233', 'admin', '2026-10-24 13:45:42'),
(3, 'María Gómez', 'maria@email.com', '123456', '622334455', 'cliente', '2026-10-24 13:46:31'),
(4, 'Carlos Ruiz', 'carlos@email.com', '123456', '633445566', 'cliente', '2026-10-24 13:46:31'),
(5, 'Lucía Fernández', 'lucia@email.com', '123456', '644556677', 'cliente', '2026-10-24 13:46:31'),
(6, 'David Martínez', 'david@email.com', '123456', '655667788', 'cliente', '2026-10-24 13:46:31'),
(7, 'Soporte Reservas', 'soporte@gestionreservas.com', 'soporte', '699887766', 'admin', '2026-10-24 13:46:31'),
(8, 'Cristian Lage', 'cristian@gmail.com', '123456', '', 'cliente', '2026-11-15 15:05:41'),
(9, 'Paco Gonzalez', 'paco@gmail.com', '123456', '', 'cliente', '2026-11-22 11:26:08');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `horarios`
--
ALTER TABLE `horarios`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `pistas`
--
ALTER TABLE `pistas`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `proveedores`
--
ALTER TABLE `proveedores`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `reservas`
--
ALTER TABLE `reservas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_reservas_usuario` (`usuario_id`),
  ADD KEY `fk_reservas_pista` (`pista_id`),
  ADD KEY `fk_reservas_horario` (`horario_id`);

--
-- Indices de la tabla `trabajadores`
--
ALTER TABLE `trabajadores`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `horarios`
--
ALTER TABLE `horarios`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `pistas`
--
ALTER TABLE `pistas`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `proveedores`
--
ALTER TABLE `proveedores`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `reservas`
--
ALTER TABLE `reservas`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT de la tabla `trabajadores`
--
ALTER TABLE `trabajadores`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `reservas`
--
ALTER TABLE `reservas`
  ADD CONSTRAINT `fk_reservas_horario` FOREIGN KEY (`horario_id`) REFERENCES `horarios` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_reservas_pista` FOREIGN KEY (`pista_id`) REFERENCES `pistas` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_reservas_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
