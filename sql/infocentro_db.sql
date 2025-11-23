-- phpMyAdmin SQL Dump
-- version 5.2.1deb3
-- https://www.phpmyadmin.net/
--
-- Servidor: localhost:3306
-- Tiempo de generación: 23-11-2025 a las 02:12:07
-- Versión del servidor: 8.0.44-0ubuntu0.24.04.1
-- Versión de PHP: 8.3.6

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `infocentro_db`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `Administradores`
--

CREATE TABLE `Administradores` (
  `id_admin` int NOT NULL,
  `nombre_usuario` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `contrasena_hash` char(97) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `Administradores`
--

INSERT INTO `Administradores` (`id_admin`, `nombre_usuario`, `contrasena_hash`) VALUES
(1, 'adminpro01', '$2y$10$K93GA5Ksfk3.GjBLMwlgTu1wTxefYuaJdwCpXKyE6CgvmS/xv4Pge'),
(2, 'adminpro02', '$2y$10$pASLmWnj9wmTrN8G3vUJT.duMQ/nGerwFVvo40kVzLt/dxnC41mBC'),
(3, 'adminpro03', '$2y$10$6MN4iyV9iFS66coh1MHiaesVABxr18AJ.vXPxrXTTiXkX2f4fjGeK'),
(4, 'adminpro04', '$2y$10$/usUSwY6C75hyc8YHXO/zOKgbK30Uj45Mf8pa0todw47pcGKziWFu'),
(5, 'adminpro05', '$2y$10$bovij86Pyrsu3MFZ9M/0gOKt4uZ9RLS5E7y2TgUs4IkmCIfxwwAu2');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ConfiguracionAcceso`
--

CREATE TABLE `ConfiguracionAcceso` (
  `id_config` int NOT NULL,
  `clave_acceso_qr` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nombre_red_wifi` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contrasena_wifi` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ultima_modificacion` datetime DEFAULT CURRENT_TIMESTAMP,
  `admin_modificador_id` int DEFAULT NULL
) ;

--
-- Volcado de datos para la tabla `ConfiguracionAcceso`
--

INSERT INTO `ConfiguracionAcceso` (`id_config`, `clave_acceso_qr`, `nombre_red_wifi`, `contrasena_wifi`, `ultima_modificacion`, `admin_modificador_id`) VALUES
(1, 'V9Xw@tXPAhnj#wV7dr0N', 'Red_Empresa_A', 'ClaveInicial', '2025-11-22 22:03:00', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `RegistrosUso`
--

CREATE TABLE `RegistrosUso` (
  `id_registro` bigint NOT NULL,
  `usuario_id` int NOT NULL,
  `tipo_evento` enum('LOGIN','QR_SCAN') COLLATE utf8mb4_unicode_ci NOT NULL,
  `fecha_hora` datetime DEFAULT CURRENT_TIMESTAMP,
  `ip_acceso` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `UsuariosComunes`
--

CREATE TABLE `UsuariosComunes` (
  `id_usuario` int NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `contrasena_hash` char(97) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nombre` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `fecha_registro` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `Administradores`
--
ALTER TABLE `Administradores`
  ADD PRIMARY KEY (`id_admin`),
  ADD UNIQUE KEY `nombre_usuario` (`nombre_usuario`);

--
-- Indices de la tabla `ConfiguracionAcceso`
--
ALTER TABLE `ConfiguracionAcceso`
  ADD PRIMARY KEY (`id_config`),
  ADD KEY `admin_modificador_id` (`admin_modificador_id`);

--
-- Indices de la tabla `RegistrosUso`
--
ALTER TABLE `RegistrosUso`
  ADD PRIMARY KEY (`id_registro`),
  ADD KEY `usuario_id` (`usuario_id`);

--
-- Indices de la tabla `UsuariosComunes`
--
ALTER TABLE `UsuariosComunes`
  ADD PRIMARY KEY (`id_usuario`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `Administradores`
--
ALTER TABLE `Administradores`
  MODIFY `id_admin` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `RegistrosUso`
--
ALTER TABLE `RegistrosUso`
  MODIFY `id_registro` bigint NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `UsuariosComunes`
--
ALTER TABLE `UsuariosComunes`
  MODIFY `id_usuario` int NOT NULL AUTO_INCREMENT;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `ConfiguracionAcceso`
--
ALTER TABLE `ConfiguracionAcceso`
  ADD CONSTRAINT `ConfiguracionAcceso_ibfk_1` FOREIGN KEY (`admin_modificador_id`) REFERENCES `Administradores` (`id_admin`);

--
-- Filtros para la tabla `RegistrosUso`
--
ALTER TABLE `RegistrosUso`
  ADD CONSTRAINT `RegistrosUso_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `UsuariosComunes` (`id_usuario`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
