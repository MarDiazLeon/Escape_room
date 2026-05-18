-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 18-05-2026 a las 22:16:45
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
-- Base de datos: `escape_room`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pistas`
--

CREATE TABLE `pistas` (
  `id` int(11) NOT NULL,
  `pregunta` text NOT NULL,
  `respuesta` varchar(100) NOT NULL,
  `mensaje_exito` text NOT NULL,
  `orden` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



INSERT INTO `pistas` (`id`, `pregunta`, `respuesta`, `mensaje_exito`, `orden`) VALUES
(1, 'Soy la estructura principal de una página web. Sin mí, no hay etiquetas ni contenido ordenado. ¿Quién soy?', 'HTML', '¡Correcto! Has desbloqueado la estructura base del servidor y los cimientos de la interfaz.', 1),
(2, 'Alerta de seguridad: Para avanzar debes romper este bucle infinito. Estoy atrapado en un ciclo sin fin porque mi condición siempre es verdadera (true). ¿Qué palabra clave de control de flujo me mantiene esclavizado aquí?', 'While', '¡Bucle roto con éxito! El procesador principal ha dejado de sobrecalentarse.', 2),
(3, 'Soy un conjunto de reglas esenciales que permite la comunicación y transferencia de hipertexto en la web a través de peticiones y respuestas entre tu navegador y yo. ¿Qué acrónimo de 4 letras me define?', 'HTTP', 'Enlace establecido. Los paquetes de datos vuelven a fluir de forma estructurada por la red.', 3),
(4, 'Soy un sistema de control de versiones distribuido. Registro los cambios en los archivos de código, permito crear ramas (branches) y mi creador es Linus Torvalds. ¿Qué comando de 3 letras soy?', 'Git', '¡CONEXIÓN COMPLETADA! Repositorio sincronizado, las ramas de seguridad se han fusionado y el servidor es tuyo.', 4);


ALTER TABLE `pistas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `orden` (`orden`);


ALTER TABLE `pistas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
