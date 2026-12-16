-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 16-12-2026 a las 23:31:24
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
-- Base de datos: `afterdark`
--
CREATE DATABASE IF NOT EXISTS `afterdark` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `afterdark`;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `books`
--

CREATE TABLE IF NOT EXISTS `books` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `author` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `cover_image` varchar(255) DEFAULT NULL,
  `publication_year` smallint(5) UNSIGNED DEFAULT NULL,
  `genre_id` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_books_user` (`user_id`),
  KEY `idx_books_genre_id` (`genre_id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `books`
--

INSERT INTO `books` (`id`, `user_id`, `title`, `author`, `description`, `cover_image`, `publication_year`, `genre_id`, `created_at`, `updated_at`) VALUES
(1, 11, 'Carrie', 'Stephen King', 'Carrie White es una adolescente marginada que vive bajo la estricta influencia de su madre religiosa. Tras años de acoso escolar, una serie de acontecimientos desencadena unos poderes sobrenaturales que cambiarán su vida.', 'uploads/carrie.jpg', 1974, 5, '2026-12-14 19:41:31', '2026-12-16 18:20:14'),
(2, 11, 'Drácula', 'Bram Stoker', 'A través de diarios y cartas, se relata la llegada del conde Drácula a Inglaterra y los inquietantes acontecimientos que rodean su presencia.', 'uploads/dracula.jpg', 1897, 5, '2026-12-14 19:41:31', '2026-12-16 18:20:14'),
(3, 11, 'Frankenstein', 'Mary Shelley', 'Victor Frankenstein, un joven científico, consigue dar vida a una criatura mediante sus experimentos. Sin embargo, horrorizado por su creación, la abandona y desencadena una tragedia.', 'uploads/frankenstein.jpg', 1818, 1, '2026-12-14 19:41:31', '2026-12-16 18:20:14'),
(4, 11, 'El resplandor', 'Stephen King', 'Jack Torrance acepta trabajar como cuidador de invierno en el aislado hotel Overlook. Allí se instala con su familia, pero el edificio esconde una presencia inquietante que amenaza con destruirlos.', 'uploads/el-resplandor.jpg', 1977, 5, '2026-12-14 19:41:31', '2026-12-16 18:20:14'),
(5, 11, 'Rebeca', 'Daphne du Maurier', 'Una joven se casa con el aristócrata Maxim de Winter y se traslada a su mansión, Manderley. Allí descubre que la memoria de la anterior esposa de su marido sigue dominando la casa.', 'uploads/rebecca.jpg', 1938, 6, '2026-12-14 19:41:31', '2026-12-16 18:20:14'),
(6, 11, 'El retrato de Dorian Gray', 'Oscar Wilde', 'Dorian Gray desea conservar eternamente su juventud y belleza. Mientras su retrato envejece y refleja las consecuencias de sus actos, él permanece físicamente inalterado.', 'uploads/dorian-gray.jpg', 1890, 2, '2026-12-14 19:41:31', '2026-12-16 18:20:14'),
(7, 11, 'La maldición de Hill House', 'Shirley Jackson', 'Un grupo de personas se reúne en Hill House para investigar sus fenómenos paranormales. La estancia pronto se convierte en una experiencia perturbadora, especialmente para Eleanor.', 'uploads/hill-house.jpg', 1959, 5, '2026-12-14 19:41:31', '2026-12-16 18:20:14'),
(8, 11, 'El hobbit', 'J. R. R. Tolkien', 'Bilbo Bolsón, un hobbit que disfruta de una vida tranquila, se embarca en una aventura junto a un grupo de enanos para recuperar un tesoro custodiado por el dragón Smaug.', 'uploads/el-hobbit.jpg', 1937, 3, '2026-12-14 19:41:31', '2026-12-16 18:20:14'),
(10, 11, 'Alas de sangre', 'Rebecca Yarros', 'Violet Sorrengail creía que a sus veinte años se uniría al Cuadrante de los Escribas para vivir una vida tranquila, estudiando sus amados libros y las historias antiguas que tanto le fascinan. Sin embargo, por órdenes de su madre, la temida comandante general, Violet debe unirse a los miles de candidatos que luchan por formar parte de la élite de los jinetes de dragones. Cuando eres más pequeña y frágil que los demás tu vida corre peligro, porque los dragones no se vinculan con humanos débiles; de hecho, los incineran. Sumado a esto, con más jinetes que dragones disponibles, buena parte de los candidatos mataría a Violet con tal de mejorar sus probabilidades de éxito; otros, como el despiadado Xaden Riorson, el líder de ala más poderoso del Cuadrante, la asesinarían simplemente por ser la hija de la comandante general. Para sobrevivir, necesitará aprovechar al máximo todo su ingenio. Día tras día, la guerra que se libra al exterior del Colegio se torna más letal, las defensas del reino se debilitan y los muertos aumentan. Por si fuera poco, Violet sospecha que los líderes de Navarre esconden un terrible secreto. Amistad, rivalidad y pasión... en el Colegio de Guerra de Basgiath todos tienen una agenda oculta y saben que una vez adentro solo hay dos graduarse o morir.', 'uploads/6d9bfb43bb357f68152d7e0c96d4bc60.jpg', 2023, 3, '2026-12-16 19:48:24', '2026-12-16 19:48:24');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `genres`
--

CREATE TABLE IF NOT EXISTS `genres` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `parent_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`),
  KEY `parent_id` (`parent_id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `genres`
--

INSERT INTO `genres` (`id`, `name`, `parent_id`) VALUES
(1, 'Ciencia ficción', NULL),
(2, 'Clásico', NULL),
(3, 'Fantasía', NULL),
(4, 'Romance', NULL),
(5, 'Terror', NULL),
(6, 'Thriller', NULL),
(7, 'Contemporáneo', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `users`
--

CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nickname` varchar(100) NOT NULL,
  `fullname` text DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `image_profile` mediumblob DEFAULT NULL,
  `reset_token` text DEFAULT NULL,
  `remember_me_token` text DEFAULT NULL,
  `social_provider` enum('','GitHub','Google','Amazon','Telegram','Twitter','Reddit','Linkedin') NOT NULL DEFAULT '',
  `admin` tinyint(1) NOT NULL DEFAULT 0,
  `reset_token_expiry` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  UNIQUE KEY `nickname` (`nickname`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `users`
--

INSERT INTO `users` (`id`, `nickname`, `fullname`, `email`, `password`, `image_profile`, `reset_token`, `remember_me_token`, `social_provider`, `admin`, `reset_token_expiry`) VALUES
(11, 'afterdark_admin', NULL, 'admin@afterdark.local', '$2y$10$J8sRkAjsAOfcGr.nB3/anuQOnR4ciYugEBhJ4Zj19qFMAHzNadV1q', NULL, NULL, NULL, '', 1, NULL);

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `books`
--
ALTER TABLE `books`
  ADD CONSTRAINT `fk_books_genre_id` FOREIGN KEY (`genre_id`) REFERENCES `genres` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_books_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Filtros para la tabla `genres`
--
ALTER TABLE `genres`
  ADD CONSTRAINT `genres_ibfk_1` FOREIGN KEY (`parent_id`) REFERENCES `genres` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
