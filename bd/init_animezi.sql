-- Script de inicializacion BD Animezi (MySQL)
CREATE DATABASE IF NOT EXISTS `animezi` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `animezi`;

-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 22-10-2024 a las 00:57:06
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `animezi`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `camisetas`
--

CREATE TABLE `camisetas` (
  `id_camisetas` int(11) NOT NULL,
  `tipo_camiseta` varchar(50) NOT NULL,
  `proveedor_camiseta` varchar(50) NOT NULL,
  `costo_camiseta` int(11) NOT NULL,
  `proveedor_estampado` varchar(50) NOT NULL,
  `costo_estampado_grande` int(11) NOT NULL,
  `costo_estampado_pequeno` int(11) NOT NULL,
  `costo_total` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `camisetas`
--

INSERT INTO `camisetas` (`id_camisetas`, `tipo_camiseta`, `proveedor_camiseta`, `costo_camiseta`, `proveedor_estampado`, `costo_estampado_grande`, `costo_estampado_pequeno`, `costo_total`) VALUES
(1, 'Camiseta Personalizada Dama', 'BASIKS.CO', 9000, 'S&M', 15000, 5000, 29000),
(2, 'Camiseta Personalizada Hombre', 'BASIKS.CO', 11000, 'SUBLIMA2', 8000, 4000, 23000),
(3, 'Camiseta Personalizada Unisex', 'ETANOL', 11000, 'MF GROUP', 12000, 8000, 31000),
(4, 'Camiseta Personalizada Dama (Tallaje reducido)', 'ETANOL', 9000, 'SUBLIMA2', 8000, 4000, 21000),
(5, 'Camiseta Normal Dama', 'BASIKS.CO', 9000, 'S&M', 15000, 0, 24000),
(6, 'Camiseta Normal Hombre', 'BASIKS.CO', 11000, 'SUBLIMA2', 8000, 0, 19000),
(7, 'Camiseta Normal Unisex', 'ETANOL', 11000, 'MF GROUP', 12000, 0, 23000),
(8, 'Camiseta Normal Doble XL', 'ETANOL', 10300, 'S&M', 10000, 0, 20300);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalles_pedidos`
--

CREATE TABLE `detalles_pedidos` (
  `id` int(11) NOT NULL,
  `pedido_id` int(11) NOT NULL,
  `producto_id` int(11) NOT NULL,
  `nombre_producto` varchar(255) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `precio` decimal(10,3) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `detalles_pedidos`
--

INSERT INTO `detalles_pedidos` (`id`, `pedido_id`, `producto_id`, `nombre_producto`, `cantidad`, `precio`) VALUES
(10, 16, 3, 'Estamp:Goku', 1, 27.800),
(11, 17, 7, 'Estamp:Akira', 1, 24.900),
(12, 17, 6, 'Estamp:Deat Note', 1, 26.500),
(13, 18, 14, 'Estamp:my hero academia', 1, 40.300),
(14, 18, 8, 'Estamp:kimetsu no Yaiba', 1, 32.500),
(15, 18, 11, 'Estamp:Tokio Revengers', 1, 32.500),
(16, 19, 3, 'Estamp:Goku', 1, 27.800);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `galeria`
--

CREATE TABLE `galeria` (
  `id` int(11) NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `descripcion` text NOT NULL,
  `precio` decimal(10,3) NOT NULL,
  `imagen` varchar(255) NOT NULL,
  `talla` varchar(50) NOT NULL,
  `categoria` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `galeria`
--

INSERT INTO `galeria` (`id`, `nombre`, `descripcion`, `precio`, `imagen`, `talla`, `categoria`) VALUES
(1, 'Estamp:cute-2', 'Descubre nuestra camiseta de anime', 27.800, '../img/kodomo/kodomo-cute (2).png', 'S', 'kodomo'),
(2, 'Estamp:cute-3', '\r\nDescubre nuestra camiseta de anime, confeccionada', 32.000, '../img/kodomo/kodomo-cute (3).png', 'L', 'kodomo'),
(3, 'Estamp:cute-4', 'Descubre nuestra camiseta de anime, confeccionada con 100% algodón de alta calidad.', 32.000, '../img/kodomo/kodomo-cute (4).png', 'L', 'kodomo'),
(4, 'Estamp:cute-5', 'Descubre nuestra camiseta de anime, confeccionada con 100% algodón de alta calidad.', 36.455, '../img/kodomo/kodomo-cute (5).png', 'XL', 'kodomo'),
(5, 'Estamp:cute-6', 'Descubre nuestra camiseta de anime, confeccionada con 100% algodón de alta calidad.', 50.455, '../img/kodomo/kodomo-cute (6).png', 'S', 'kodomo'),
(6, 'Estamp:cute-7', 'Descubre nuestra camiseta de anime, confeccionada con 100% algodón de alta calidad.', 30.550, '../img/kodomo/kodomo-cute (7).png', 'S', 'kodomo'),
(7, 'Estamp:cute-8', '\r\nDescubre nuestra camiseta de anime, confeccionada con 100% algodón de alta calidad.', 30.550, '../img/kodomo/kodomo-cute (8).png', 'M', 'kodomo'),
(8, 'Estamp:cute-9', '\r\nDescubre nuestra camiseta de anime, confeccionada con 100% algodón de alta calidad.', 30.550, '../img/kodomo/kodomo-cute (9).png', 'M', 'kodomo'),
(9, 'Estamp:cute-10', '\r\nDescubre nuestra camiseta de anime, confeccionada con 100% algodón de alta calidad.', 36.455, '../img/kodomo/kodomo-cute (10).png', 'L', 'kodomo'),
(10, 'Estamp:cute-11', '\r\nDescubre nuestra camiseta de anime, confeccionada con 100% algodón de alta calidad.', 30.550, '../img/kodomo/kodomo-cute (11).png', 'M', 'kodomo'),
(11, 'Estamp:cute-12', '\r\nDescubre nuestra camiseta de anime, confeccionada con 100% algodón de alta calidad.', 36.450, '../img/kodomo/kodomo-cute (12).png', 'L', 'kodomo'),
(12, 'Estamp:cute', '\r\nDescubre nuestra camiseta de anime, confeccionada con 100% algodón de alta calidad.', 36.500, '../img/kodomo/kodomo-cute (1).png', 'XL', 'kodomo'),
(13, 'Estamp:Seine-1', 'Descubre nuestra camiseta de anime, confeccionada con 100% algodón de alta calidad.', 30.550, '../img/sheine/sheine (1).png', 'S', 'seine'),
(14, 'Estamp:Seine-2', 'Descubre nuestra camiseta de anime, confeccionada con 100% algodón de alta calidad.', 50.550, '../img/sheine/sheine (2).png', 'M', 'seine'),
(15, 'Estamp:Seine-3', 'Descubre nuestra camiseta de anime, confeccionada con 100% algodón de alta calidad.', 30.550, '../img/sheine/sheine (3).png', 'L', 'seine'),
(16, 'Estamp:Seine-4', 'Descubre nuestra camiseta de anime, confeccionada con 100% algodón de alta calidad.', 30.550, '../img/sheine/sheine (4).png', 'XL', 'seine\r\n'),
(17, 'Estamp:Seine-5', '\r\nDescubre nuestra camiseta de anime, confeccionada con 100% algodón de alta calidad.', 50.455, '../img/sheine/sheine (5).png', 'L', 'seine'),
(18, 'Estamp:Seine-6', '\r\nDescubre nuestra camiseta de anime, confeccionada con 100% algodón de alta calidad.', 36.450, '../img/sheine/sheine (6).png', 'S', 'seine'),
(19, 'Estamp:Seine-7', 'Descubre nuestra camiseta de anime, confeccionada con 100% algodón de alta calidad.', 36.455, '\r\n../img/sheine/sheine (7).png', 'S', 'seine'),
(20, 'Estamp:Levi Ackerman', 'Descubre nuestra camiseta de anime, confeccionada con 100% algodón de alta calidad.', 30.550, '../img/shone/camisa (1).png', 'S', 'shone'),
(21, 'Estamp:My Hero Academia', 'Descubre nuestra camiseta de anime, confeccionada con 100% algodón de alta calidad.', 50.455, '../img/shone/camisa (2).png', 'M', 'shone'),
(22, 'Estamp:My Hero Academia Izuku', 'Descubre nuestra camiseta de anime, confeccionada con 100% algodón de alta calidad.', 30.550, '../img/shone/camisa (3).png', 'XL', 'shone'),
(23, 'Estamp:Attack On Titan Eren', 'Descubre nuestra camiseta de anime, confeccionada con 100% algodón de alta calidad.\r\n', 30.550, '../img/shone/camisa (4).png', 'S', 'shone'),
(24, 'Estamp:Blue-lock', 'Descubre nuestra camiseta de anime, confeccionada con 100% algodón de alta calidad.', 36.450, '../img/shone/camisa (5).png ', 'M', 'shone'),
(25, 'Estamp:My Hero Academia Izuko', 'Descubre nuestra camiseta de anime, confeccionada con 100% algodón de alta calidad.', 30.550, '../img/shone/camisa (6).png', 'L', 'shone'),
(26, 'Estamp:Anime', 'Descubre nuestra camiseta de anime, confeccionada con 100% algodón de alta calidad.', 30.550, '../img/shone/camisa (7).png', 'M', 'shone'),
(27, 'Estamp:Blue-lock', 'Descubre nuestra camiseta de anime, confeccionada con 100% algodón de alta calidad.', 30.550, '../img/shone/camisa (8).png', 'L', 'shone');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `galeria_detalles_pedidos`
--

CREATE TABLE `galeria_detalles_pedidos` (
  `id` int(11) NOT NULL,
  `id_pedido` int(11) NOT NULL,
  `id_producto` int(11) NOT NULL,
  `precio` decimal(10,3) NOT NULL,
  `cantidad` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `galeria_detalles_pedidos`
--

INSERT INTO `galeria_detalles_pedidos` (`id`, `id_pedido`, `id_producto`, `precio`, `cantidad`) VALUES
(1, 8, 2, 32.000, 1),
(2, 8, 1, 27.800, 1),
(3, 11, 2, 32.000, 2),
(4, 12, 1, 27.800, 1),
(5, 13, 1, 27.800, 1),
(6, 13, 2, 32.000, 1),
(7, 14, 1, 27.800, 1),
(8, 14, 2, 32.000, 1),
(9, 15, 1, 27.800, 1),
(10, 16, 1, 27.800, 1),
(11, 17, 27, 30.550, 2),
(12, 18, 26, 30.550, 1),
(13, 19, 1, 27.800, 1),
(14, 19, 3, 32.000, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `galeria_pedido`
--

CREATE TABLE `galeria_pedido` (
  `id` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `descuento` varchar(50) NOT NULL,
  `direccion` varchar(50) NOT NULL,
  `total` decimal(10,3) NOT NULL,
  `fecha` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `galeria_pedido`
--

INSERT INTO `galeria_pedido` (`id`, `id_usuario`, `descuento`, `direccion`, `total`, `fecha`) VALUES
(1, 16, 'descuento10', '', 123.800, '2024-10-15 00:20:56'),
(2, 16, 'descuento10', '', 123.800, '2024-10-15 00:20:49'),
(3, 16, 'descuento10', '', 123.800, '2024-10-15 00:06:33'),
(4, 16, 'descuento10', '', 59.800, '2024-10-15 00:09:41'),
(5, 16, 'descuento10', '', 59.800, '2024-10-15 00:12:38'),
(6, 16, 'descuento10', '', 59.800, '2024-10-15 00:13:55'),
(7, 16, 'descuento10', '', 59.800, '2024-10-15 00:15:08'),
(8, 16, 'descuento10', '', 59.800, '2024-10-15 00:16:14'),
(9, 16, 'descuento10', '', 64.000, '2024-10-15 00:19:02'),
(10, 16, 'descuento10', '', 64.000, '2024-10-15 00:19:05'),
(11, 16, 'descuento10', '', 64.000, '2024-10-15 00:20:01'),
(12, 16, 'descuento10', '', 27.800, '2024-10-15 01:43:21'),
(13, 55, 'descuento10', 'calle 34 carrera 34 c41', 59.800, '2024-10-17 16:24:03'),
(14, 55, 'descuento10', 'calle 34 carrera 34 c41', 59.800, '2024-10-17 16:24:30'),
(15, 55, 'descuento10', 'loreto', 27.800, '2024-10-17 16:27:18'),
(16, 30, 'descuento10', 'loreto', 27.800, '2024-10-17 20:36:56'),
(17, 60, 'descuento10', 'loreto', 61.100, '2024-10-18 00:01:14'),
(18, 60, 'descuento10', 'loreto', 30.550, '2024-10-18 00:04:09'),
(19, 30, 'descuento10', 'calle 34 carrera 34 c41', 59.800, '2024-10-21 22:54:48');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `imagenes`
--

CREATE TABLE `imagenes` (
  `id_imagen` int(11) NOT NULL,
  `nombre_imagen` varchar(255) NOT NULL,
  `imagen_url` varchar(255) NOT NULL,
  `alt_text` varchar(255) NOT NULL,
  `data_name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `imagenes`
--

INSERT INTO `imagenes` (`id_imagen`, `nombre_imagen`, `imagen_url`, `alt_text`, `data_name`) VALUES
(1, 'kimetsu', '../img/estamapos/diseñ (1).png', 'kimetsu', 'kimetsu-estamp #1'),
(2, 'izuku', '../img/estamapos/diseñ (13).png', 'izuku', 'Izuku-estamp #13'),
(3, 'dabi', '../img/estamapos/diseñ (3).png', 'dabi', 'Dabi-estamp #3'),
(4, 'goku', '../img/estamapos/diseñ (4).png', 'goku', 'goku-estamp #4'),
(5, 'eren', '../img/estamapos/diseñ (5).png', 'eren', 'Eren-estamp #5'),
(6, 'titan', '../img/estamapos/diseñ (6).png', 'titan', 'Titan-estamp #6'),
(7, 'naruto', '../img/estamapos/diseñ (7).png', 'naruto', 'Naruto-estamp #7'),
(8, 'yato', '../img/estamapos/diseñ (8).png', 'yato', 'Yato-estamp #8'),
(9, 'chainsaw man', '../img/estamapos/diseñ (9).png', 'chainsaw man', 'Chainsaw-estamp #9'),
(10, 'naruto', '../img/estamapos/diseñ (10).png', 'naruto', 'Naruto-estamp #10'),
(11, 'goku', '../img/estamapos/diseñ (11).png', 'goku', 'Goku-estamp #11'),
(12, 'bluelock', '../img/estamapos/diseñ (12).png', 'bluelock', 'Bluelock-estamp #12'),
(13, 'nezuko', '../img/estamapos/diseñ (14).png', 'nezuko', 'Nezuko-estamp #14'),
(14, 'naruto', '../img/estamapos/diseñ (15).png', 'naruto', 'naruto-estamp #15'),
(15, 'naruto', '../img/estamapos/diseñ (2).png', 'naruto', 'Naruto-estamp #2'),
(16, 'goku', '../img/dragball-img/goku1.png', 'goku', 'goku #1'),
(17, 'manjiro', '../img/tokyoreveng-img/manjiro1.png', 'manjiro', 'manjiro #1'),
(18, 'shoto todoroki', '../img/myheroacade-img/shoto1.png', 'shoto todoroki', 'shoto todoroki  #1'),
(19, 'vegeta', '../img/dragball-img/vegeta1.png', 'vegeta', 'vegeta  #1'),
(20, 'draken', '../img/tokyoreveng-img/draken1.png', 'draken', 'draken  #1'),
(21, 'tanjiro', '../img/kimesut-img/tanjiro3.png', 'tanjiro', 'tanjiro  #3'),
(22, 'deat note', '../img/deatnote-img/deatnote1.png', 'deat note', 'deat note  #2'),
(23, 'nezuko', '../img/kimesut-img/nezuko2.png', 'nezuko', 'nezuko #2'),
(24, 'nezuko', '../img/kimesut-img/nezuko3.png', 'nezuko', 'nezuko  #3'),
(25, 'nezuko', '../img/kimesut-img/nezuko2.png', 'nezuko', 'nezuko  #2'),
(26, 'nezuko', '../img/kimesut-img/nezuko1.png', 'nezuko', 'nezuko  #1'),
(27, 'zenitsu', '../img/kimesut-img/zenitsu5.png', 'zenitsu', 'zenitsu  #5'),
(28, 'tanjiro', '../img/kimesut-img/tanjiro1.png', 'tanjiro', 'tanjiro  #1'),
(29, 'tanjiro', '../img/kimesut-img/tanjiro2.png', 'tanjiro', 'tanjiro  #2'),
(30, 'tanjiro', '../img/kimesut-img/tanjiro4.png', 'tanjiro', 'tanjiro  #4'),
(31, 'tanjiro', '../img/kimesut-img/tanjiro5.png', 'tanjiro', 'tanjiro  #5'),
(32, 'zenitsu', '../img/kimesut-img/zenitsu1.png', 'zenitsu', 'zenitsu  #1'),
(33, 'zenitsu', '../img/kimesut-img/zenitsu2.png', 'zenitsu', 'zenitsu  #2'),
(34, 'zenitsu', '../img/kimesut-img/zenitsu3.png', 'zenitsu', 'zenitsu  #3'),
(35, 'zenitsu', '../img/kimesut-img/zenitsu4.png', 'zenitsu', 'zenitsu  #4'),
(36, 'bulma', '../img/dragball-img/bulma2.png', 'bulma', 'bulma  #2'),
(37, 'bulma', '../img/dragball-img/bulma3.png', 'bulma', 'bulma  #3'),
(38, 'numero 18', '../img/dragball-img/182.png', 'numero 18', 'el androide número 18 #2'),
(39, 'goku', '../img/dragball-img/goku3.png', 'goku', 'goku #3'),
(40, 'goku', '../img/dragball-img/goku4.png', 'goku', 'goku #4'),
(41, 'goku', '../img/dragball-img/goku5.png', 'goku', 'goku #5'),
(42, 'vegeta', '../img/dragball-img/vegeta3.png', 'vegeta', 'vegeta #3'),
(43, 'vegeta', '../img/dragball-img/vegeta4.png', 'vegeta', 'vegeta #4'),
(44, 'deat note', '../img/deatnote-img/deatnote3.png', 'deat note', 'deat note #3'),
(45, 'deat note', '../img/deatnote-img/deatnote6.png', 'deat note', 'deat note #6'),
(46, 'deat note', '../img/deatnote-img/deatnote7.png', 'deat note', 'deat note #7'),
(47, 'manjiro', '../img/tokyoreveng-img/manjiro2.png', 'manjiro', 'manjiro #2'),
(48, 'manjiro', '../img/tokyoreveng-img/manjiro3.png', 'manjiro', 'manjiro #3'),
(49, 'manjiro', '../img/tokyoreveng-img/manjiro4.png', 'manjiro', 'manjiro #4'),
(50, 'manjiro', '../img/tokyoreveng-img/manjiro5.png', 'manjiro', 'manjiro #5'),
(51, 'manjiro', '../img/tokyoreveng-img/manjiro6.png', 'manjiro', 'manjiro #6'),
(52, 'draken', '../img/tokyoreveng-img/draken1.png', 'draken', 'draken #1'),
(53, 'draken', '../img/tokyoreveng-img/draken2.png', 'draken', 'draken #2'),
(54, 'draken', '../img/tokyoreveng-img/draken3.png', 'draken', 'draken #3'),
(55, 'draken', '../img/tokyoreveng-img/draken4.png', 'draken', 'draken #4'),
(56, 'draken', '../img/tokyoreveng-img/draken5.png', 'draken', 'draken #5'),
(57, 'takemichi', '../img/tokyoreveng-img/takemichi1.png', 'takemichi', 'takemichi #1'),
(58, 'takemichi', '../img/tokyoreveng-img/takemichi2.png', 'takemichi', 'takemichi #2'),
(59, 'takemichi', '../img/tokyoreveng-img/takemichi3.png', 'takemichi', 'takemichi #3'),
(60, 'takemichi', '../img/tokyoreveng-img/takemichi4.png', 'takemichi', 'takemichi #4'),
(61, 'takemichi', '../img/tokyoreveng-img/takemichi5.png', 'takemichi', 'takemichi #5'),
(62, 'izuku midoriya', '../img/myheroacade-img/izuku 1.png', 'izuku midoriya', 'izuku #1'),
(63, 'izuku midoriya', '../img/myheroacade-img/izuku2.png', 'izuku midoriya', 'izuku #2'),
(64, 'izuku midoriya', '../img/myheroacade-img/izuku3.png', 'izuku midoriya', 'izuku #3'),
(65, 'izuku midoriya', '../img/myheroacade-img/izuku4.png', 'izuku midoriya', 'izuku #4'),
(66, 'izuku midoriya', '../img/myheroacade-img/izuku5.png', 'izuku midoriya', 'izuku #5'),
(67, 'shoto todoroki', '../img/myheroacade-img/shoto1.png', 'shoto todoroki', 'shoto todoroki #1'),
(68, 'shoto todoroki', '../img/myheroacade-img/shoto2.png', 'shoto todoroki', 'shoto todoroki #2'),
(69, 'shoto todoroki', '../img/myheroacade-img/shoto3.png', 'shoto todoroki', 'shoto todoroki #2'),
(70, 'shoto todoroki', '../img/myheroacade-img/shoto4.png', 'shoto todoroki', 'shoto todoroki #4'),
(71, 'shoto todoroki', '../img/myheroacade-img/shoto5.png', 'shoto todoroki', 'shoto todoroki #5'),
(72, 'bang', '../img/7pecadoscapitale-img/bang (1).png', 'bang', 'bang #1'),
(73, 'bang', '../img/7pecadoscapitale-img/bang (2).png', 'bang', 'bang #2'),
(74, 'bang', '../img/7pecadoscapitale-img/bang (3).png', 'bang', 'bang #3'),
(75, 'bang', '../img/7pecadoscapitale-img/bang (4).png', 'bang', 'bang #4'),
(76, 'bang', '../img/7pecadoscapitale-img/bang (5).png', 'bang', 'bang #5'),
(77, 'elizabeth', '../img/7pecadoscapitale-img/elizabeth (1).png', 'elizabeth', 'elizabeth #1'),
(78, 'elizabeth', '../img/7pecadoscapitale-img/elizabeth (2).png', 'elizabeth', 'elizabeth #2'),
(79, 'elizabeth', '../img/7pecadoscapitale-img/elizabeth (3).png', 'elizabeth', 'elizabeth #3'),
(80, 'elizabeth', '../img/7pecadoscapitale-img/elizabeth (4).png', 'elizabeth', 'elizabeth #4'),
(81, 'elizabeth', '../img/7pecadoscapitale-img/elizabeth (5).png', 'elizabeth', 'elizabeth #5'),
(82, 'meliodas', '../img/7pecadoscapitale-img/Meliodas (1).png', 'meliodas', 'meliodas #1'),
(83, 'meliodas', '../img/7pecadoscapitale-img/Meliodas (2).png', 'meliodas', 'meliodas #2'),
(84, 'meliodas', '../img/7pecadoscapitale-img/Meliodas (3).png', 'meliodas', 'meliodas #3'),
(85, 'meliodas', '../img/7pecadoscapitale-img/Meliodas (4).png', 'meliodas', 'meliodas #4'),
(86, 'meliodas', '../img/7pecadoscapitale-img/Meliodas (5).png', 'meliodas', 'meliodas #5'),
(87, 'eren', '../img/ataquealostitanes-img/eren (1).png', 'eren', 'eren #1'),
(88, 'eren', '../img/ataquealostitanes-img/eren (3).png', 'eren', 'eren #3'),
(89, 'eren', '../img/ataquealostitanes-img/eren (2).png', 'eren', 'eren #2'),
(90, 'eren', '../img/ataquealostitanes-img/eren (4).png', 'eren', 'eren #4'),
(91, 'eren', '../img/ataquealostitanes-img/eren (5).png', 'eren', 'eren #5'),
(92, 'levi', '../img/ataquealostitanes-img/Levi (1).png', 'levi', 'levi #1'),
(93, 'levi', '../img/ataquealostitanes-img/Levi (2).png', 'levi', 'levi #2'),
(94, 'levi', '../img/ataquealostitanes-img/Levi (3).png', 'levi', 'levi #3'),
(95, 'levi', '../img/ataquealostitanes-img/Levi (4).png', 'levi', 'levi #4'),
(96, 'levi', '../img/ataquealostitanes-img/Levi (5).png', 'levi', 'levi #5'),
(97, 'mikasa', '../img/ataquealostitanes-img/Mikasa (1).png', 'mikasa', 'mikasa #1'),
(98, 'mikasa', '../img/ataquealostitanes-img/Mikasa (2).png', 'mikasa', 'mikasa #2'),
(99, 'mikasa', '../img/ataquealostitanes-img/Mikasa (3).png', 'mikasa', 'mikasa #3'),
(100, 'mikasa', '../img/ataquealostitanes-img/Mikasa (4).png', 'mikasa', 'mikasa #4'),
(101, 'mikasa', '../img/ataquealostitanes-img/Mikasa (5).png', 'mikasa', 'mikasa #5'),
(102, 'Meguru', '../img/bluelock-img/Meguru (1).png', 'Meguru', 'meguru #1'),
(103, 'Meguru', '../img/bluelock-img/Meguru (2).png', 'Meguru', 'meguru #2'),
(104, 'Meguru', '../img/bluelock-img/Meguru (3).png', 'Meguru', 'meguru #3'),
(105, 'Meguru', '../img/bluelock-img/Meguru (4).png', 'Meguru', 'meguru #4'),
(106, 'Meguru', '../img/bluelock-img/Meguru (5).png', 'Meguru', 'meguru #5'),
(107, 'Rensuke', '../img/bluelock-img/Rensuke (1).png', 'Rensuke', 'rensuke  #1'),
(108, 'Rensuke', '../img/bluelock-img/Rensuke (3).png', 'Rensuke', 'rensuke  #3'),
(109, 'Rensuke', '../img/bluelock-img/Rensuke (4).png', 'Rensuke', 'rensuke  #4'),
(110, 'Rensuke', '../img/bluelock-img/Rensuke (2).png', 'Rensuke', 'rensuke  #2'),
(111, 'Rensuke', '../img/bluelock-img/Rensuke (5).png', 'Rensuke', 'rensuke  #5'),
(112, 'Yoichi', '../img/bluelock-img/Yoichi (1).png', 'Yoichi', 'yoichi #1'),
(113, 'Yoichi', '../img/bluelock-img/Yoichi (2).png', 'Yoichi', 'yoichi #2'),
(114, 'Yoichi', '../img/bluelock-img/Yoichi (3).png', 'Yoichi', 'yoichi #3'),
(115, 'Yoichi', '../img/bluelock-img/Yoichi (4).png', 'Yoichi', 'yoichi #4'),
(116, 'Yoichi', '../img/bluelock-img/Yoichi (5).png', 'Yoichi', 'yoichi #5'),
(117, 'angeldevil', '../img/chainsawman-img/angeldevil (1).png', 'angeldevil', 'angeldevil #1'),
(118, 'angeldevil', '../img/chainsawman-img/angeldevil (2).png', 'angeldevil', 'angeldevil #2'),
(119, 'angeldevil ', '../img/chainsawman-img/angeldevil (3).png', 'angeldevil', 'angeldevil #3'),
(120, 'angeldevil', '../img/chainsawman-img/angeldevil (4).png', 'angeldevil', 'angeldevil #4'),
(121, 'angeldevil', '../img/chainsawman-img/angeldevil (5).png', 'angeldevil', 'angeldevil #5'),
(122, 'denji', '../img/chainsawman-img/denji (1).png', 'denji', 'denji #1'),
(123, 'denji', '../img/chainsawman-img/denji (2).png', 'denji', 'denji #2'),
(124, 'denji', '../img/chainsawman-img/denji (3).png', 'denji', 'denji #3'),
(125, 'denji', '../img/chainsawman-img/denji (4).png', 'denji', 'denji #4'),
(126, 'denji', '../img/chainsawman-img/denji (5).png', 'denji', 'denji #5'),
(127, 'makima', '../img/chainsawman-img/Makima (1).png', 'makima', 'makima #1'),
(128, 'makima', '../img/chainsawman-img/Makima (2).png', 'makima', 'makima #2'),
(129, 'makima', '../img/chainsawman-img/Makima (3).png', 'makima', 'makima #3'),
(130, 'makima', '../img/chainsawman-img/Makima (4).png', 'makima', 'makima #4'),
(131, 'makima', '../img/chainsawman-img/Makima (5).png', 'makima', 'makima #5'),
(132, 'mei Aihara', '../img/citrus-img/Mei Aihara (1).png', 'mei Aihara', 'mei aihara #1'),
(133, 'mei Aihara', '../img/citrus-img/Mei Aihara (2).png', 'mei Aihara', 'mei aihara #2'),
(134, 'mei Aihara', '../img/citrus-img/Mei Aihara (3).png', 'mei Aihara', 'mei aihara #3'),
(135, 'mei Aihara', '../img/citrus-img/Mei Aihara (4).png', 'mei Aihara', 'mei aihara #4'),
(136, 'mei Aihara', '../img/citrus-img/Mei Aihara (5).png', 'mei Aihara', 'mei aihara #5'),
(137, 'sara tachibana', '../img/citrus-img/SaraTachibana (1).png', 'sara tachibana', 'sara tachibana  #1'),
(138, 'sara tachibana', '../img/citrus-img/SaraTachibana (2).png', 'sara tachibana', 'sara tachibana  #2'),
(139, 'sara tachibana', '../img/citrus-img/SaraTachibana (3).png', 'sara tachibana', 'sara tachibana  #3'),
(140, 'sara tachibana', '../img/citrus-img/SaraTachibana (4).png', 'sara tachibana', 'sara tachibana  #4'),
(141, 'sara tachibana', '../img/citrus-img/SaraTachibana (5).png', 'sara tachibana', 'sara tachibana  #5'),
(142, 'yuzu aihara', '../img/citrus-img/YuzuAihara  (1).png', 'yuzu aihara', 'yuzu aihara   #1'),
(143, 'yuzu aihara', '../img/citrus-img/YuzuAihara  (2).png', 'yuzu aihara', 'yuzu aihara   #2'),
(144, 'yuzu aihara ', '../img/citrus-img/YuzuAihara  (3).png', 'yuzu aihara ', 'yuzu aihara   #3'),
(145, 'yuzu aihara ', '../img/citrus-img/YuzuAihara  (4).png', 'yuzu aihara ', 'yuzu aihara   #4'),
(146, 'naruto', '../img/naruto-img/naruto (1).png', 'naruto', 'naruto #1'),
(147, 'naruto', '../img/naruto-img/naruto (2).png', 'naruto', 'naruto #2'),
(148, 'naruto', '../img/naruto-img/naruto (3).png', 'naruto', 'naruto #3'),
(149, 'naruto', '../img/naruto-img/naruto (4).png', 'naruto', 'naruto #4'),
(150, 'naruto', '../img/naruto-img/naruto (5).png', 'naruto', 'naruto #5'),
(151, 'sakura', '../img/naruto-img/sakura (1).png', 'sakura', 'sakura #1'),
(152, 'sakura', '../img/naruto-img/sakura (2).png', 'sakura', 'sakura #2'),
(153, 'sakura', '../img/naruto-img/sakura (3).png', 'sakura', 'sakura #3'),
(154, 'sakura', '../img/naruto-img/sakura (4).png', 'sakura', 'sakura #4'),
(155, 'sakura', '../img/naruto-img/sakura (5).png', 'sakura', 'sakura #5'),
(156, 'sasuke', '../img/naruto-img/sasuke (1).png', 'sasuke', 'sasuke #1'),
(157, 'sasuke', '../img/naruto-img/sasuke (2).png', 'sasuke', 'sasuke #2'),
(158, 'sasuke', '../img/naruto-img/sasuke (3).png', 'sasuke', 'sasuke #3'),
(159, 'sasuke', '../img/naruto-img/sasuke (4).png', 'sasuke', 'sasuke #4'),
(160, 'sasuke', '../img/naruto-img/sasuke (5).png', 'sasuke', 'sasuke #5'),
(161, 'hiyori', '../img/noragami-img/hiyori (1).png', 'hiyori', 'hiyori #1'),
(162, 'hiyori', '../img/noragami-img/hiyori (2).png', 'hiyori', 'hiyori #2'),
(163, 'hiyori', '../img/noragami-img/hiyori (3).png', 'hiyori', 'hiyori #3'),
(164, 'hiyori', '../img/noragami-img/hiyori (4).png', 'hiyori', 'hiyori #4'),
(165, 'hiyori', '../img/noragami-img/hiyori (5).png', 'hiyori', 'hiyori #5'),
(166, 'yato', '../img/noragami-img/yato (1).png', 'yato', 'yato #1'),
(167, 'yato', '../img/noragami-img/yato (2).png', 'yato', 'yato #2'),
(168, 'yato', '../img/noragami-img/yato (3).png', 'yato', 'yato #3'),
(169, 'yato', '../img/noragami-img/yato (4).png', 'yato', 'yato #4'),
(170, 'yato', '../img/noragami-img/yato (5).png', 'yato', 'yato #5'),
(171, 'yukine', '../img/noragami-img/yukine (1).png', 'yukine', 'yukine #1'),
(172, 'yukine', '../img/noragami-img/yukine (3).png', 'yukine', 'yukine #3'),
(173, 'yukine', '../img/noragami-img/yukine (4).png', 'yukine', 'yukine #4'),
(174, 'yukine', '../img/noragami-img/yukine (5).png', 'yukine', 'yukine #5'),
(175, 'genos', '../img/onepushman-img/genos (1).png', 'genos', 'genos #1'),
(176, 'genos', '../img/onepushman-img/genos (2).png', 'genos', 'genos #2'),
(177, 'genos', '../img/onepushman-img/genos (3).png', 'genos', 'genos #3'),
(178, 'genos', '../img/onepushman-img/genos (4).png', 'genos', 'genos #4'),
(179, 'genos', '../img/onepushman-img/genos (5).png', 'genos', 'genos #5'),
(180, 'saitama', '../img/onepushman-img/saitama (1).png', 'saitama', 'saitama #1'),
(181, 'saitama', '../img/onepushman-img/saitama (2).png', 'saitama', 'saitama #2'),
(182, 'saitama', '../img/onepushman-img/saitama (3).png', 'saitama', 'saitama #3'),
(183, 'saitama', '../img/onepushman-img/saitama (4).png', 'saitama', 'saitama #4'),
(184, 'saitama', '../img/onepushman-img/saitama (5).png', 'saitama', 'saitama #5'),
(185, 'tatsumaki', '../img/onepushman-img/tatsumaki (1).png', 'tatsumaki', 'tatsumaki #1'),
(186, 'tatsumaki', '../img/onepushman-img/tatsumaki (2).png', 'tatsumaki', 'tatsumaki #2'),
(187, 'tatsumaki', '../img/onepushman-img/tatsumaki (3).png', 'tatsumaki', 'tatsumaki #3'),
(188, 'ayane', '../img/overflow-img/Ayane (1).png', 'ayane', 'ayane #1'),
(189, 'ayane', '../img/overflow-img/Ayane (2).png', 'ayane', 'ayane #2'),
(190, 'ayane', '../img/overflow-img/Ayane (3).png', 'ayane', 'ayane #3'),
(191, 'ayane', '../img/overflow-img/Ayane (4).png', 'ayane', 'ayane #4'),
(192, 'ayane', '../img/overflow-img/Ayane (5).png', 'ayane', 'ayane #5'),
(193, 'Kazushi', '../img/overflow-img/Kazushi.png', 'Kazushi', 'Kazushi #1'),
(194, 'kotone', '../img/overflow-img/kotone (1).png', 'kotone', 'kotone  #1'),
(195, 'kotone', '../img/overflow-img/kotone (2).png', 'kotone', 'kotone  #2'),
(196, 'kotone', '../img/overflow-img/kotone (3).png', 'kotone', 'kotone  #3'),
(197, 'kotone', '../img/overflow-img/kotone (4).png', 'kotone', 'kotone  #4'),
(198, 'echidna', '../img/redzero-img/Echidna (1).png', 'echidna', 'echidna #1'),
(199, 'echidna', '../img/redzero-img/Echidna (2).png', 'echidna', 'echidna #2'),
(200, 'echidna', '../img/redzero-img/Echidna (3).png', 'echidna', 'echidna #3'),
(201, 'echidna', '../img/redzero-img/Echidna (4).png', 'echidna', 'echidna #4'),
(202, 'echidna', '../img/redzero-img/Echidna (5).png', 'echidna', 'echidna #5'),
(203, 'satella', '../img/redzero-img/Satella (1).png', 'satella', 'satella #1'),
(204, 'satella', '../img/redzero-img/Satella (2).png', 'satella', 'satella #2'),
(205, 'satella', '../img/redzero-img/Satella (3).png', 'satella', 'satella #3'),
(206, 'satella', '../img/redzero-img/Satella (4).png', 'satella', 'satella #4'),
(207, 'satella', '../img/redzero-img/Satella (5).png', 'satella', 'satella #5'),
(208, 'subaru', '../img/redzero-img/Subaru (1).png', 'subaru', 'subaru #1'),
(209, 'subaru', '../img/redzero-img/Subaru (2).png', 'subaru', 'subaru #2'),
(210, 'subaru', '../img/redzero-img/Subaru (3).png', 'subaru', 'subaru #3'),
(211, 'subaru', '../img/redzero-img/Subaru (4).png', 'subaru', 'subaru #4'),
(212, 'subaru', '../img/redzero-img/Subaru (5).png', 'subaru', 'subaru #5');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `medios`
--

CREATE TABLE `medios` (
  `id_medio` int(11) NOT NULL,
  `id_pedido` int(11) NOT NULL,
  `id_galeria_pedido` int(11) NOT NULL,
  `id_pedido_personalizado` int(11) NOT NULL,
  `id_camisetas` int(11) NOT NULL,
  `id_imagenes` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `mensajes_contactanos`
--

CREATE TABLE `mensajes_contactanos` (
  `id` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `mensaje` text NOT NULL,
  `fecha` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `mensajes_contactanos`
--

INSERT INTO `mensajes_contactanos` (`id`, `id_usuario`, `mensaje`, `fecha`) VALUES
(4, 16, 'necesito resolver lo de un pedido', '2024-10-14 19:40:11');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pedido`
--

CREATE TABLE `pedido` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `direccion` varchar(50) NOT NULL,
  `codigo_descuento` varchar(50) NOT NULL,
  `fecha` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `pedido`
--

INSERT INTO `pedido` (`id`, `usuario_id`, `direccion`, `codigo_descuento`, `fecha`) VALUES
(5, 16, 'calle 34 carrera 34 c41', 'descuento10', '2024-10-14 15:34:22'),
(6, 16, 'loreto', 'descuento10', '2024-10-14 15:40:04'),
(7, 55, 'calle 34 carrera 34 c41', 'descuento10', '2024-10-17 17:22:24'),
(8, 60, 'calle 34 carrera 34 c41', 'descuento10', '2024-10-18 00:14:49'),
(9, 16, 'calle 34 carrera 34 c41', 'descuento10', '2024-10-21 13:22:57'),
(10, 16, 'loreto', 'descuento10', '2024-10-21 13:27:21'),
(11, 16, 'loreto', 'descuento10', '2024-10-21 13:27:38'),
(12, 16, 'loreto', 'descuento10', '2024-10-21 13:28:35'),
(13, 16, 'medellin', 'descuento10', '2024-10-21 13:43:25'),
(14, 16, 'loreto', 'descuento10', '2024-10-21 13:45:20'),
(15, 16, 'loreto', 'descuento10', '2024-10-21 13:45:46'),
(16, 16, 'calle 34 carrera 34 c41', 'descuento10', '2024-10-21 13:54:05'),
(17, 16, 'calle 56', 'desue10', '2024-10-21 13:54:50'),
(18, 16, 'loreto', 'descuento10', '2024-10-21 14:02:31'),
(19, 30, 'loreto', 'descuento10', '2024-10-21 19:30:34');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pedido_personalizado`
--

CREATE TABLE `pedido_personalizado` (
  `id` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `direccion` varchar(50) NOT NULL,
  `diseño` varchar(50) NOT NULL,
  `texto_personalizado` varchar(50) NOT NULL,
  `fuente_texto` varchar(50) NOT NULL,
  `qr` int(11) NOT NULL,
  `talla` varchar(10) NOT NULL,
  `codigo_descuento` varchar(50) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `precio_total` decimal(10,3) NOT NULL,
  `imagen` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `pedido_personalizado`
--

INSERT INTO `pedido_personalizado` (`id`, `id_usuario`, `direccion`, `diseño`, `texto_personalizado`, `fuente_texto`, `qr`, `talla`, `codigo_descuento`, `cantidad`, `precio_total`, `imagen`) VALUES
(23, 16, 'calle 34 carrera 34 c41', 'Dabi-estamp #3', 'hi', 'arial', 1, 'S', 'descuento10', 1, 45.000, 'http://localhost/seria/phpuploads_imagesCaptura de pantalla 2024-10-14 095812.png'),
(24, 55, 'calle 34 carrera 34 c41', 'manjiro #3', 'anime-zi', 'monospace', 2, 'M', 'descuento10', 1, 45.000, 'http://localhost/seria/phpuploads_imagesCaptura de pantalla 2024-10-17 130018.png'),
(25, 60, 'calle 34 carrera 34 c41', 'Izuku-estamp #13', 'soy la ostia hp', 'georgina', 1, 'M', 'descuento10', 2, 90.000, 'http://localhost/seria/phpuploads_imagesCaptura de pantalla 2024-10-17 192109.png'),
(26, 60, 'calle 34 carrera 34 c41', 'Izuku-estamp #13', 'hi', 'arial', 1, 'M', 'descuento10', 1, 45.000, 'http://localhost/seria/uploads_imagesCaptura de pantalla 2024-10-17 192413.png'),
(27, 60, 'calle 34 carrera 34 c41', 'goku-estamp #4', 'ostias', 'georgina', 0, 'XL', 'descuento10', 1, 45.000, 'http://localhost/seria/uploads_imagesCaptura de pantalla 2024-10-17 192730.png'),
(28, 60, 'calle 34 carrera 34 c41', '', 'prueba', 'arial', 1, 'S', 'descuento10', 1, 45.000, 'http://localhost/loco/uploads_imagesCaptura de pantalla 2024-10-17 192730.png'),
(29, 60, 'calle 34 carrera 34 c41', '', 'prueba', 'arial', 1, 'S', 'descuento10', 1, 45.000, 'http://localhost/loco/uploads_imagesCaptura de pantalla 2024-10-17 192730.png'),
(30, 60, 'calle 34 carrera 34 c41', '', 'prueba', 'arial', 1, 'S', 'descuento10', 1, 45.000, 'http://localhost/loco/php/uploads_imagesCaptura de pantalla 2024-10-17 192730.png'),
(31, 60, 'calle 34 carrera 34 c41', '', 'prueba', 'arial', 1, 'S', 'descuento10', 1, 45.000, 'http://localhost/loco/Captura de pantalla 2024-10-17 192730.png'),
(32, 60, 'calle 34 carrera 34 c41', '', 'prueba', 'arial', 1, 'S', 'descuento10', 1, 45.000, 'http://localhost/loco/uploads_imagesCaptura de pantalla 2024-10-17 192730.png'),
(33, 60, 'calle 34 carrera 34 c41', '', 'prueba', 'arial', 1, 'S', 'descuento10', 1, 45.000, 'http://localhost/loco/pp/uploads_imagesCaptura de pantalla 2024-10-17 192730.png'),
(34, 60, 'calle 34 carrera 34 c41', '', 'prueba', 'arial', 1, 'S', 'descuento10', 1, 45.000, 'http://localhost/loco/php/uploads_imagesCaptura de pantalla 2024-10-17 192730.png'),
(35, 60, 'calle 34 carrera 34 c41', '', 'prueba', 'arial', 1, 'S', 'descuento10', 1, 45.000, 'http://localhost/loco/php/uploads_imagesuploads_imagesCaptura de pantalla 2024-10-17 192730.png'),
(36, 60, 'calle 34 carrera 34 c41', '', 'prueba', 'arial', 1, 'S', 'descuento10', 1, 45.000, 'http://localhost/loco/php/uploads_imagesuploads_imagesCaptura de pantalla 2024-10-17 192730.png'),
(37, 60, 'calle 34 carrera 34 c41', '', 'prueba', 'arial', 1, 'S', 'descuento10', 1, 45.000, 'http://localhost/loco/uploads_imagesCaptura de pantalla 2024-10-17 192730.png'),
(38, 60, 'calle 34 carrera 34 c41', '', 'prueba', 'arial', 1, 'S', 'descuento10', 1, 45.000, 'http://localhost/loco/uploads_imagesCaptura de pantalla 2024-10-17 192730.png'),
(39, 60, 'calle 34 carrera 34 c41', '', 'prueba', 'arial', 1, 'S', 'descuento10', 1, 45.000, 'http://localhost/loco/uploads_images/Captura de pantalla 2024-10-17 192730.png'),
(40, 60, 'calle 34 carrera 34 c41', '', 'prueba', 'arial', 1, 'S', 'descuento10', 1, 45.000, 'http://localhost/loco/uploads_images/Captura de pantalla 2024-10-17 192730.png'),
(41, 60, 'loreto', 'Dabi-estamp #3', 'hi', 'arial', 1, 'S', 'descuento10', 1, 45.000, 'http://localhost/loco/uploads_images/Captura de pantalla 2024-10-17 194757.png');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `permisos`
--

CREATE TABLE `permisos` (
  `id` int(11) NOT NULL,
  `rol` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `permisos`
--

INSERT INTO `permisos` (`id`, `rol`) VALUES
(1, 'administrador'),
(2, 'lector');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `idproductos` int(11) NOT NULL,
  `nombre` varchar(200) NOT NULL,
  `descripcion` text NOT NULL,
  `precio` decimal(10,3) NOT NULL,
  `stock` int(11) NOT NULL,
  `imagen` varchar(255) NOT NULL,
  `valoracion` decimal(3,2) NOT NULL,
  `talla` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `productos`
--

INSERT INTO `productos` (`idproductos`, `nombre`, `descripcion`, `precio`, `stock`, `imagen`, `valoracion`, `talla`) VALUES
(1, 'Estamp:Anime', 'Descubre nuestra camiseta de anime,confeccionada con 100% algodón de alta calidad', 24.900, 0, '../img/animecami10.jpg', 4.00, 'xl'),
(2, 'Estamp:Yumeko', 'Descubre nuestra camiseta de anime,confeccionada con 100% algodón de alta calidad.', 27.800, 0, '../img/yumecocami.jpg', 4.00, 'XL'),
(3, 'Estamp:Goku', 'Descubre nuestra camiseta de anime,confeccionada con 100% algodón de alta calidad.', 27.800, 0, '../img/gokucami.jpg', 4.00, 'L'),
(4, 'Estamp:Goku', 'Descubre nuestra camiseta de anime,confeccionada con 100% algodón de alta calidad.', 24.900, 0, '../img/gokucami2.jpg', 3.50, 'L'),
(5, 'Estamp:Naruto', 'Descubre nuestra camiseta de anime,confeccionada con 100% algodón de alta calidad.', 27.900, 0, '../img/narutocami.jpg', 3.50, 's'),
(6, 'Estamp:Deat Note', 'Descubre nuestra camiseta de anime,confeccionada con 100% algodón de alta calidad.', 26.500, 0, '../img/deatcami.jpg', 4.10, 'L'),
(7, 'Estamp:Akira', 'Descubre nuestra camiseta de anime,confeccionada con 100% algodón de alta calidad.', 24.900, 0, '../img/akiracami.jpg', 4.00, 'M'),
(8, 'Estamp:kimetsu no Yaiba', 'Descubre nuestra camiseta de anime,confeccionada con 100% algodón de alta calidad.', 32.500, 0, '../img/kimetcami.jpg', 4.70, 'xl'),
(9, 'Estamp:Anime', 'Descubre nuestra camiseta de anime,confeccionada con 100% algodón de alta calidad.', 32.500, 0, '../img/animecami.jpg', 3.50, 's'),
(10, 'Estamp:Anime', 'Descubre nuestra camiseta de anime,confeccionada con 100% algodón de alta calidad.', 31.500, 0, '../img/camis_disen1.jpg', 3.00, 'M'),
(11, 'Estamp:Tokio Revengers', 'Descubre nuestra camiseta de anime,confeccionada con 100% algodón de alta calidad.', 32.500, 0, '../img/tokiocami.jpg', 3.30, 'xl'),
(12, 'Estamp:anime', 'Descubre nuestra camiseta de anime,confeccionada con 100% algodón de alta calidad.', 32.500, 0, '../img/camis_disen3.jpg', 3.00, 'm'),
(13, 'Estamp:anime', 'Descubre nuestra camiseta de anime,confeccionada con 100% algodón de alta calidad.', 17.300, 0, '../img/camis_disen4.jpg', 3.50, 'L'),
(14, 'Estamp:my hero academia', 'Descubre nuestra camiseta de anime,confeccionada con 100% algodón de alta calidad.', 40.300, 0, '../img/herocami.jpg', 4.00, 's');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `reseñas`
--

CREATE TABLE `reseñas` (
  `id` int(11) NOT NULL,
  `correo` varchar(50) NOT NULL,
  `calificacion` int(11) NOT NULL,
  `reseña` text NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `fecha` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `reseñas`
--

INSERT INTO `reseñas` (`id`, `correo`, `calificacion`, `reseña`, `id_usuario`, `fecha`) VALUES
(19, 'yato@gmail.com', 3, 'mala calidad', 16, '2024-10-14 19:35:40'),
(20, 'yamileth@gmail.com', 3, 'muy bueno', 16, '2024-10-14 22:01:02'),
(21, 'aurelio@gmail.com', 4, 'muy buena tela', 55, '2024-10-17 17:05:31'),
(22, 'seria@gmail.com', 4, 'hola esta bueno ', 60, '2024-10-18 00:13:53');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuario`
--

CREATE TABLE `usuario` (
  `id` int(20) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `apellido` varchar(20) NOT NULL,
  `email` varchar(50) NOT NULL,
  `telefono` varchar(15) NOT NULL,
  `rol` int(11) NOT NULL,
  `password` varchar(50) NOT NULL,
  `password2` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuario`
--

INSERT INTO `usuario` (`id`, `nombre`, `apellido`, `email`, `telefono`, `rol`, `password`, `password2`) VALUES
(16, 'juana', 'lopez', 'yato@gmail.com', '78656763', 2, '12345', '12345'),
(17, 'serianny', 'moreno', 'hola@gmail.com', '87654332', 2, '123', '123'),
(19, 'valentina', 'cadavid', 'va@gmail.com', '6754543', 2, 'herculito', 'herculito'),
(20, 'valentina', 'cadavid', 'va@gmail.com', '78665442', 2, 'herculito', 'herculito'),
(21, 'ana', 'lopez', 'jjjj@ss', '554342', 2, '123', '123'),
(22, 'maria', 'gonzalez', 'mari@gmail.com', '89676554', 2, '123', '123'),
(23, 'maria', 'gonzalez', 'mari@gmail.com', '7866755', 2, '123', '123'),
(27, 'Duff', 'Cifuentes', 'yo@gmail.com', '654543342', 2, '1234', '1234'),
(29, 'yamileth', 'sanchez', 'yami@gmail.com', '65543', 2, '3535', '3535'),
(30, 'serianny', 'moreno', 'seriannymoreno@gmail.com', '67565543', 1, '0909', '0909'),
(42, 'carlos', 'sanchez', 'sanchez@gmail.com', '67545437', 2, '6666', '6666'),
(45, 'mariaclara', 'gonzalez', 'mariaclara@gmail.com', '554533343', 1, '12345', '12345'),
(46, 'lucerito', 'cadavid', 'lu@gmail.com', '564543543', 1, '1023', '1023'),
(49, 'Bruno', 'Mars', 'brunito@gmail.com', '55543', 2, '7777', '7777'),
(50, 'mario ', 'gonzalez', 'mario@gmail.com', '3137414510', 2, '4545', '4545'),
(51, 'sofia', 'gonzalez', 'sofi@gmail.com', '3131346987', 2, '8989', '4545'),
(52, 'sol', 'marin', 'sol@gmail.com', '3000786454', 2, '7878', '7878'),
(53, 'jose', 'borjas', 'jose@gmail.com', '3131346987', 2, '3434', '3434'),
(54, 'chiqui', 'marin', 'seri@gmail.com', '3000786454', 2, '6767', '6767'),
(55, 'aurelio', 'gomez', 'aur@gmail.com', '8787676907', 2, '5656', '5656'),
(60, 'loco', 'gonzalez', 'gon@gmail.com', '8977676565', 2, '9090', '9090');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `camisetas`
--
ALTER TABLE `camisetas`
  ADD PRIMARY KEY (`id_camisetas`);

--
-- Indices de la tabla `detalles_pedidos`
--
ALTER TABLE `detalles_pedidos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `detalles_pedidos_ibfk_1` (`pedido_id`),
  ADD KEY `producto_id` (`producto_id`);

--
-- Indices de la tabla `galeria`
--
ALTER TABLE `galeria`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `galeria_detalles_pedidos`
--
ALTER TABLE `galeria_detalles_pedidos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_pedido` (`id_pedido`),
  ADD KEY `id_producto` (`id_producto`);

--
-- Indices de la tabla `galeria_pedido`
--
ALTER TABLE `galeria_pedido`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_usuario` (`id_usuario`);

--
-- Indices de la tabla `imagenes`
--
ALTER TABLE `imagenes`
  ADD PRIMARY KEY (`id_imagen`);

--
-- Indices de la tabla `medios`
--
ALTER TABLE `medios`
  ADD PRIMARY KEY (`id_medio`),
  ADD KEY `id_pedido` (`id_pedido`),
  ADD KEY `id_galeria_pedido` (`id_galeria_pedido`),
  ADD KEY `id_pedido_personalizado` (`id_pedido_personalizado`),
  ADD KEY `id_camisetas` (`id_camisetas`),
  ADD KEY `id_imagenes` (`id_imagenes`);

--
-- Indices de la tabla `mensajes_contactanos`
--
ALTER TABLE `mensajes_contactanos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_usuario` (`id_usuario`);

--
-- Indices de la tabla `pedido`
--
ALTER TABLE `pedido`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_id` (`usuario_id`);

--
-- Indices de la tabla `pedido_personalizado`
--
ALTER TABLE `pedido_personalizado`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_usuario` (`id_usuario`);

--
-- Indices de la tabla `permisos`
--
ALTER TABLE `permisos`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`idproductos`);

--
-- Indices de la tabla `reseñas`
--
ALTER TABLE `reseñas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_usuario` (`id_usuario`);

--
-- Indices de la tabla `usuario`
--
ALTER TABLE `usuario`
  ADD PRIMARY KEY (`id`),
  ADD KEY `rol` (`rol`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `camisetas`
--
ALTER TABLE `camisetas`
  MODIFY `id_camisetas` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `detalles_pedidos`
--
ALTER TABLE `detalles_pedidos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT de la tabla `galeria`
--
ALTER TABLE `galeria`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT de la tabla `galeria_detalles_pedidos`
--
ALTER TABLE `galeria_detalles_pedidos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT de la tabla `galeria_pedido`
--
ALTER TABLE `galeria_pedido`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT de la tabla `imagenes`
--
ALTER TABLE `imagenes`
  MODIFY `id_imagen` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=213;

--
-- AUTO_INCREMENT de la tabla `medios`
--
ALTER TABLE `medios`
  MODIFY `id_medio` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `mensajes_contactanos`
--
ALTER TABLE `mensajes_contactanos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `pedido`
--
ALTER TABLE `pedido`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT de la tabla `pedido_personalizado`
--
ALTER TABLE `pedido_personalizado`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT de la tabla `permisos`
--
ALTER TABLE `permisos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `productos`
--
ALTER TABLE `productos`
  MODIFY `idproductos` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT de la tabla `reseñas`
--
ALTER TABLE `reseñas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT de la tabla `usuario`
--
ALTER TABLE `usuario`
  MODIFY `id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=61;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `detalles_pedidos`
--
ALTER TABLE `detalles_pedidos`
  ADD CONSTRAINT `detalles_pedidos_ibfk_1` FOREIGN KEY (`pedido_id`) REFERENCES `pedido` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `detalles_pedidos_ibfk_2` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`idproductos`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `galeria_detalles_pedidos`
--
ALTER TABLE `galeria_detalles_pedidos`
  ADD CONSTRAINT `galeria_detalles_pedidos_ibfk_1` FOREIGN KEY (`id_pedido`) REFERENCES `galeria_pedido` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `galeria_detalles_pedidos_ibfk_2` FOREIGN KEY (`id_producto`) REFERENCES `galeria` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `galeria_pedido`
--
ALTER TABLE `galeria_pedido`
  ADD CONSTRAINT `galeria_pedido_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuario` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `medios`
--
ALTER TABLE `medios`
  ADD CONSTRAINT `medios_ibfk_1` FOREIGN KEY (`id_camisetas`) REFERENCES `camisetas` (`id_camisetas`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `medios_ibfk_2` FOREIGN KEY (`id_galeria_pedido`) REFERENCES `galeria_pedido` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `medios_ibfk_3` FOREIGN KEY (`id_pedido_personalizado`) REFERENCES `pedido_personalizado` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `medios_ibfk_4` FOREIGN KEY (`id_pedido`) REFERENCES `pedido` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `medios_ibfk_5` FOREIGN KEY (`id_imagenes`) REFERENCES `imagenes` (`id_imagen`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `mensajes_contactanos`
--
ALTER TABLE `mensajes_contactanos`
  ADD CONSTRAINT `mensajes_contactanos_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuario` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `pedido`
--
ALTER TABLE `pedido`
  ADD CONSTRAINT `pedido_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuario` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `pedido_personalizado`
--
ALTER TABLE `pedido_personalizado`
  ADD CONSTRAINT `pedido_personalizado_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuario` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `reseñas`
--
ALTER TABLE `reseñas`
  ADD CONSTRAINT `reseñas_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuario` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `usuario`
--
ALTER TABLE `usuario`
  ADD CONSTRAINT `usuario_ibfk_1` FOREIGN KEY (`rol`) REFERENCES `permisos` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
