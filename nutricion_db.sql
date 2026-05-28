-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 28-05-2026 a las 23:57:41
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
-- Base de datos: `nutricion_db`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalles_dieta`
--

CREATE TABLE `detalles_dieta` (
  `id` int(11) NOT NULL,
  `id_registro` int(11) NOT NULL,
  `dia` varchar(15) NOT NULL,
  `desayuno` text NOT NULL,
  `almuerzo` text NOT NULL,
  `cena` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `detalles_dieta`
--

INSERT INTO `detalles_dieta` (`id`, `id_registro`, `dia`, `desayuno`, `almuerzo`, `cena`) VALUES
(1, 7, 'Lunes', 'Avena con leche descremada y manzana', 'Pechuga de pollo hervida con arroz integral', 'Sándwich de pan integral con pechuga de pavo'),
(2, 7, 'Martes', 'Claras de huevo con tomate y cebolla', 'Filete de pescado blanco al vapor con quinoa', 'Tostadas de deshebrada de pollo (sin grasa)'),
(3, 7, 'Miércoles', 'Yogur griego 0% grasa con papaya', 'Lentejas guisadas con plátano macho y verduras', 'Ensalada de espinacas con queso panela'),
(4, 7, 'Jueves', 'Licuado de plátano con avena y agua', 'Tacos de guisado de champiñones y verduras', 'Sopa de pasta integral con verduras'),
(5, 7, 'Viernes', 'Pan tostado integral con requesón y miel', 'Caldo de res desgrasado con bastantes verduras', 'Pescado a la plancha con puré de papa (sin mantequilla)'),
(6, 7, 'Sábado', 'Fruta picada (melón, sandía) con queso cottage', 'Pollo a la mexicana con frijoles de la olla', 'Pita integral rellena de vegetales al vapor'),
(7, 7, 'Domingo', 'Enchiladas verdes de pollo (sin freír la tortilla)', 'Filete de res magro con ensalada de la casa', 'Sopa de hongos con epazote'),
(8, 8, 'Lunes', 'Huevos con espinacas y aguacate', 'Pechuga a la plancha con ensalada verde', 'Salmón o filete de pescado con brócoli al vapor'),
(9, 8, 'Martes', 'Omelette de champiñones y queso', 'Ensalada de atún en agua con aderezo de oliva', 'Tacos de lechuga con carne molida de res'),
(10, 8, 'Miércoles', 'Licuado de proteína con fresas y almendras', 'Pollo al curry con verduras (sin arroz)', 'Calabacitas rellenas de queso y pollo'),
(11, 8, 'Jueves', 'Huevos estrellados con tocino de pavo y nopal', 'Bife de carne con espárragos grillados', 'Sopa de verduras con pollo deshebrado'),
(12, 8, 'Viernes', 'Aguacate relleno de huevo al horno', 'Cerdo en salsa verde con nopales', 'Ensalada César con pollo (sin crotones)'),
(13, 8, 'Sábado', 'Plato de requesón con nueces y semillas', 'Pescado empapelado con verduras mixtas', 'Brochetas de pollo y pimiento morrón'),
(14, 8, 'Domingo', 'Chilaquiles ligeros en cama de nopal con pollo', 'Carne asada con cebollitas y guacamole', 'Consomé de pollo claro con verduras');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `historial_diagnosticos`
--

CREATE TABLE `historial_diagnosticos` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp(),
  `puntos_grasas` int(11) NOT NULL,
  `puntos_carbos` int(11) NOT NULL,
  `puntos_organizacion` int(11) NOT NULL,
  `tipo_menu` varchar(100) NOT NULL,
  `desayuno_plato` text NOT NULL,
  `comida_plato` text NOT NULL,
  `cena_plato` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `historial_diagnosticos`
--

INSERT INTO `historial_diagnosticos` (`id`, `usuario_id`, `fecha_registro`, `puntos_grasas`, `puntos_carbos`, `puntos_organizacion`, `tipo_menu`, `desayuno_plato`, `comida_plato`, `cena_plato`) VALUES
(1, 1, '2026-05-25 21:54:23', 5, 5, 6, 'Menú de Variación Glucémica Inteligente', 'Avena templada en agua con canela, semillas de chía y un puñado de almendras.', 'Filete de pechuga asada, ensalada fresca de pepino con lechuga y media taza de arroz integral.', 'Sopa de verduras casera con dados de pollo deshebrado y calabacitas.'),
(2, 2, '2026-05-26 00:42:41', 12, 12, 12, 'Menú de Variación Glucémica Inteligente', 'Omelette de claras con espinacas y champiñones + 1 rebanada de pan integral tostado.', 'Filete de pechuga asada, ensalada fresca de pepino con lechuga y media taza de arroz integral.', 'Dos tacos en tortilla de maíz con requesón fresco, acompañados de salsa verde casera.'),
(3, 11, '2026-05-26 23:33:16', 7, 2, 3, 'Menú de Variación Cardioprotectora Ligera', 'Ensalada de frutas frescas (melón, sandía y papaya) espolvoreada con queso cottage bajo en grasa.', 'Tinga de pollo cocinada sin aceite (con puro puré de jitomate natural) y 3 tostadas horneadas.', 'Sincronizada ligera con una tortilla de harina integral, queso panela y una rebanada de jamón.'),
(4, 12, '2026-05-28 02:09:59', 7, 8, 9, 'Menú de Variación Glucémica Inteligente', 'Yogur griego sin azúcar con fresas picadas y 3 cucharadas de salvado de trigo integral.', 'Filete de pechuga asada, ensalada fresca de pepino con lechuga y media taza de arroz integral.', 'Dos tacos en tortilla de maíz con requesón fresco, acompañados de salsa verde casera.'),
(5, 13, '2026-05-28 04:23:43', 8, 8, 6, 'Menú de Variación Glucémica Inteligente', 'Avena templada en agua con canela, semillas de chía y un puñado de almendras crujientes.', 'Tiras de filete de res salteadas con pimientos morrones, cebolla y nopales asados.', 'Dos tacos en tortilla de maíz con requesón fresco, acompañados de salsa verde casera.'),
(6, 13, '2026-05-28 17:59:39', 8, 8, 6, 'Menú de Variación Glucémica Inteligente', 'Omelette de claras con espinacas y champiñones + 1 rebanada de pan integral tostado.', 'Lentejas cocidas con cubos de pechuga de pavo, acompañadas de aguacate y jitomate picado.', 'Ensalada ligera de atún en agua con cubos de queso panela, apio y un toque sutil de aceite de oliva.'),
(7, 14, '2026-05-28 18:00:56', 8, 9, 10, 'Menú de Variación Glucémica Inteligente', 'Yogur griego sin azúcar con fresas picadas y 3 cucharadas de salvado de trigo integral.', 'Lentejas cocidas con cubos de pechuga de pavo, acompañadas de aguacate y jitomate picado.', 'Sopa de verduras casera con dados de pollo deshebrado y calabacitas tiernas.'),
(8, 14, '2026-05-28 18:01:10', 8, 9, 10, 'Menú de Variación Glucémica Inteligente', 'Avena templada en agua con canela, semillas de chía y un puñado de almendras crujientes.', 'Lentejas cocidas con cubos de pechuga de pavo, acompañadas de aguacate y jitomate picado.', 'Ensalada ligera de atún en agua con cubos de queso panela, apio y un toque sutil de aceite de oliva.'),
(9, 15, '2026-05-28 18:10:06', 8, 6, 6, 'Menú de Variación Cardioprotectora Ligera (Bajo en Grasas)', 'Avena con leche descremada y manzana', 'Pechuga de pollo hervida con arroz integral', 'Sándwich de pan integral con pechuga de pavo'),
(10, 16, '2026-05-28 18:13:53', 5, 5, 6, 'Menú de Variación Glucémica Inteligente (Bajo en Carbohidratos)', 'Huevos con espinacas y aguacate', 'Pechuga a la plancha con ensalada verde', 'Salmón o filete de pescado con brócoli al vapor');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `respuestas_triaje`
--

CREATE TABLE `respuestas_triaje` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `grasas_fritos` varchar(20) NOT NULL,
  `grasas_adiciones` varchar(20) NOT NULL,
  `grasas_botanas` varchar(20) NOT NULL,
  `grasas_piel` varchar(20) NOT NULL,
  `carbos_bebidas` varchar(20) NOT NULL,
  `carbos_refinados` varchar(20) NOT NULL,
  `carbos_antojos` varchar(20) NOT NULL,
  `carbos_azucar` varchar(20) NOT NULL,
  `org_omitir` varchar(20) NOT NULL,
  `org_calle` varchar(20) NOT NULL,
  `org_verduras` varchar(20) NOT NULL,
  `org_pantalla` varchar(20) NOT NULL,
  `fecha_evaluacion` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `respuestas_triaje`
--

INSERT INTO `respuestas_triaje` (`id`, `usuario_id`, `grasas_fritos`, `grasas_adiciones`, `grasas_botanas`, `grasas_piel`, `carbos_bebidas`, `carbos_refinados`, `carbos_antojos`, `carbos_azucar`, `org_omitir`, `org_calle`, `org_verduras`, `org_pantalla`, `fecha_evaluacion`) VALUES
(1, 11, 'Priorizo preparacion', 'Indispensable añadir', 'Frecuentemente compr', 'Frecuentemente como ', 'Evito azúcares y úni', 'Priorizo opciones 10', 'Evito los antojos du', 'Suelo añadir múltipl', 'Me concentro exclusi', 'Frecuentemente compr', 'A veces consumo vege', 'Suelo comer interact', '2026-05-26 23:33:16'),
(2, 12, 'Ocasionalmente consu', 'Suelo añadir chorros', 'Frecuentemente compr', 'Frecuentemente como ', 'Suelo añadir azúcar ', 'Frecuentemente elijo', 'Frecuentemente caigo', 'Suelo añadir múltipl', 'Sento ver series y s', 'Ocasionalmente como ', 'Excluyo por completo', 'Mantengo una pantall', '2026-05-28 02:09:59'),
(3, 13, 'Priorizo preparacion', 'Indispensable añadir', 'Frecuentemente compr', 'Incapaz de retirar l', 'Modero mi consumo pr', 'Forma diaria baso mi', 'Forma diaria necesit', 'Modero las cucharada', 'Me concentro exclusi', 'Frecuentemente compr', 'A veces consumo vege', 'Mantengo una pantall', '2026-05-28 04:23:43'),
(4, 13, 'Priorizo preparacion', 'Indispensable añadir', 'Frecuentemente compr', 'Incapaz de retirar l', 'Modero mi consumo pr', 'Forma diaria baso mi', 'Forma diaria necesit', 'Modero las cucharada', 'Me concentro exclusi', 'Frecuentemente compr', 'A veces consumo vege', 'Mantengo una pantall', '2026-05-28 17:59:39'),
(5, 14, 'Priorizo preparacion', 'Indispensable añadir', 'Frecuentemente compr', 'Incapaz de retirar l', 'Suelo añadir azúcar ', 'Forma diaria baso mi', 'Ocasionalmente busco', 'Forma diaria consumo', 'No tengo un horario ', 'Casi todas mis comid', 'A veces consumo vege', 'Mantengo una pantall', '2026-05-28 18:00:56'),
(6, 14, 'Priorizo preparacion', 'Indispensable añadir', 'Frecuentemente compr', 'Incapaz de retirar l', 'Suelo añadir azúcar ', 'Forma diaria baso mi', 'Ocasionalmente busco', 'Forma diaria consumo', 'No tengo un horario ', 'Casi todas mis comid', 'A veces consumo vege', 'Mantengo una pantall', '2026-05-28 18:01:10'),
(7, 15, 'Ocasionalmente consu', 'Indispensable añadir', 'Ocasionalmente consu', 'Incapaz de retirar l', 'Evito azúcares y úni', 'Forma diaria baso mi', 'Evito los antojos du', 'Forma diaria consumo', 'Me concentro exclusi', 'Casi todas mis comid', 'Consumo diariamente ', 'Mantengo una pantall', '2026-05-28 18:10:06'),
(8, 16, 'Priorizo preparacion', 'Suelo añadir chorros', 'Evito las botanas pr', 'Incapaz de retirar l', 'Modero mi consumo pr', 'Forma diaria baso mi', 'Evito los antojos du', 'Modero las cucharada', 'Me concentro exclusi', 'Casi todas mis comid', 'Consumo diariamente ', 'Mantengo una pantall', '2026-05-28 18:13:53');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `edad` int(11) NOT NULL,
  `estatura` decimal(5,2) NOT NULL,
  `peso` decimal(5,2) NOT NULL,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `nombre`, `edad`, `estatura`, `peso`, `fecha_registro`) VALUES
(1, 'jose', 13, 1.80, 66.90, '2026-05-25 21:52:30'),
(2, 'jose', 21, 1.68, 88.90, '2026-05-26 00:40:55'),
(3, 'jose', 21, 1.68, 88.90, '2026-05-26 00:45:53'),
(4, 'jose', 21, 1.68, 88.90, '2026-05-26 00:46:42'),
(5, 'jose', 21, 1.68, 88.90, '2026-05-26 00:49:48'),
(6, 'jose', 21, 1.68, 88.90, '2026-05-26 16:01:36'),
(7, 'jose', 21, 1.68, 88.90, '2026-05-26 16:02:13'),
(8, 'jose', 21, 1.68, 88.90, '2026-05-26 16:02:38'),
(9, 'jose', 21, 1.68, 88.90, '2026-05-26 16:05:51'),
(10, 'jose', 21, 1.68, 88.90, '2026-05-26 16:14:05'),
(11, 'jose', 21, 1.68, 88.90, '2026-05-26 23:32:16'),
(12, 'jose', 21, 1.68, 88.90, '2026-05-28 02:05:55'),
(13, 'jose', 21, 1.68, 88.90, '2026-05-28 04:22:54'),
(14, 'jose', 21, 1.68, 88.90, '2026-05-28 18:00:19'),
(15, 'jose', 21, 1.68, 88.90, '2026-05-28 18:09:40'),
(16, 'jose', 21, 1.68, 88.90, '2026-05-28 18:13:31');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `detalles_dieta`
--
ALTER TABLE `detalles_dieta`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `historial_diagnosticos`
--
ALTER TABLE `historial_diagnosticos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_id` (`usuario_id`);

--
-- Indices de la tabla `respuestas_triaje`
--
ALTER TABLE `respuestas_triaje`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_id` (`usuario_id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `detalles_dieta`
--
ALTER TABLE `detalles_dieta`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT de la tabla `historial_diagnosticos`
--
ALTER TABLE `historial_diagnosticos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `respuestas_triaje`
--
ALTER TABLE `respuestas_triaje`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `historial_diagnosticos`
--
ALTER TABLE `historial_diagnosticos`
  ADD CONSTRAINT `historial_diagnosticos_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `respuestas_triaje`
--
ALTER TABLE `respuestas_triaje`
  ADD CONSTRAINT `respuestas_triaje_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
