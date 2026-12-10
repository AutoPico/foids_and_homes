-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 10, 2026 at 12:59 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `pibd`
--

-- --------------------------------------------------------

--
-- Table structure for table `anuncios`
--

CREATE TABLE `anuncios` (
  `IdAnuncio` int(11) NOT NULL,
  `TAnuncio` smallint(6) NOT NULL,
  `TVivienda` smallint(6) NOT NULL,
  `FPrincipal` varchar(255) NOT NULL,
  `Alternativo` varchar(255) NOT NULL,
  `Titulo` varchar(150) NOT NULL,
  `Precio` decimal(10,2) NOT NULL,
  `Texto` text NOT NULL,
  `Ciudad` varchar(100) NOT NULL,
  `Pais` int(11) NOT NULL,
  `Superficie` decimal(8,2) NOT NULL,
  `NHabitaciones` int(11) NOT NULL,
  `NBanyos` int(11) NOT NULL,
  `Planta` int(11) NOT NULL,
  `Anyo` int(11) NOT NULL,
  `FRegistro` timestamp NOT NULL DEFAULT current_timestamp(),
  `Usuario` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `anuncios`
--

INSERT INTO `anuncios` (`IdAnuncio`, `TAnuncio`, `TVivienda`, `FPrincipal`, `Alternativo`, `Titulo`, `Precio`, `Texto`, `Ciudad`, `Pais`, `Superficie`, `NHabitaciones`, `NBanyos`, `Planta`, `Anyo`, `FRegistro`, `Usuario`) VALUES
(11, 2, 2, 'img/anuncio1.jpg', 'Salón luminoso de vivienda en alquiler en Alicante', 'Piso luminoso en el centro de Alicante', 750.00, 'Vivienda reformada de 3 habitaciones cerca del tram y comercios.', 'Alicante', 1, 95.00, 3, 2, 3, 2008, '2026-11-10 10:00:00', 5),
(12, 1, 2, 'img/anuncio2.jpg', 'Terraza con vistas al mar en venta en Alicante', 'Ático con terraza en Alicante', 245000.00, 'Ático soleado con amplia terraza, garaje y zonas comunes.', 'Alicante', 1, 110.00, 3, 2, 7, 2018, '2026-11-12 15:20:00', 5),
(13, 2, 5, 'img/anuncio3.jpg', 'Plaza de garaje cubierta en alquiler en Madrid', 'Garaje cerrado en Chamberí', 120.00, 'Plaza de garaje de fácil acceso con puerta automática.', 'Madrid', 1, 18.00, 0, 0, -1, 2005, '2026-11-14 08:40:00', 6),
(14, 2, 4, 'img/anuncio4.jpg', 'Escaparate de local comercial en alquiler en Alicante', 'Local comercial a pie de calle en Alicante', 980.00, 'Local diáfano con buen escaparate en zona de paso.', 'Alicante', 1, 85.00, 0, 1, 0, 2012, '2026-11-16 11:10:00', 6),
(15, 1, 1, 'img/anuncio5.jpg', 'Fachada de vivienda de obra nueva en venta en Valencia', 'Vivienda de obra nueva en Valencia', 295000.00, 'Promoción reciente con eficiencia energética A y trastero.', 'Valencia', 1, 105.00, 3, 2, 4, 2025, '2026-11-18 16:05:00', 5),
(16, 2, 3, 'img/anuncio6.jpg', 'Despacho luminoso de oficina en alquiler en Madrid', 'Oficina exterior equipada en Madrid', 1350.00, 'Oficina lista para entrar con sala de reuniones y fibra.', 'Madrid', 1, 120.00, 2, 1, 2, 2015, '2026-11-20 07:50:00', 7),
(17, 2, 2, 'img/anuncio7.jpg', 'Apartamento reformado en alquiler en Lyon', 'Apartamento céntrico en Lyon', 890.00, 'Apartamento acogedor bien comunicado con metro y tranvía.', 'Lyon', 2, 68.00, 2, 1, 2, 2010, '2026-11-22 14:30:00', 7),
(18, 1, 2, 'img/anuncio8.jpg', 'Vivienda tradicional en venta en Oporto', 'Vivienda con patio en Oporto', 210000.00, 'Casa con patio interior tranquilo y mucha luz natural.', 'Oporto', 3, 130.00, 3, 2, 1, 1998, '2026-11-24 09:25:00', 8),
(19, 2, 2, 'img/anuncio9.jpg', 'Dormitorio doble de piso en alquiler en Alicante', 'Estudio moderno cerca de la playa en Alicante', 690.00, 'Estudio funcional a pocos minutos de la playa y servicios.', 'Alicante', 1, 52.00, 1, 1, 5, 2020, '2026-11-25 18:15:00', 5),
(20, 1, 4, 'img/anuncio10.jpg', 'Interior amplio de local comercial en venta en Milán', 'Local comercial en zona comercial de Milán', 340000.00, 'Amplio local comercial adecuado para comercio o estudio.', 'Milán', 1, 140.00, 0, 2, 0, 2016, '2026-11-26 12:00:00', 8);

-- --------------------------------------------------------

--
-- Table structure for table `estilos`
--

CREATE TABLE `estilos` (
  `IdEstilo` int(11) NOT NULL,
  `Nombre` varchar(100) NOT NULL,
  `Descripcion` text DEFAULT NULL,
  `Fichero` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `estilos`
--

INSERT INTO `estilos` (`IdEstilo`, `Nombre`, `Descripcion`, `Fichero`) VALUES
(1, 'principal', 'Estilo principal', 'principal.css'),
(2, 'principal', 'Estilo claro por defecto del sitio', 'css/principal.css'),
(3, 'noche', 'Estilo oscuro para entornos con poca luz', 'css/noche.css'),
(4, 'contraste', 'Estilo de alto contraste visual', 'css/contraste.css'),
(5, 'grande', 'Estilo con tamaño de texto ampliado', 'css/grande.css');

-- --------------------------------------------------------

--
-- Table structure for table `fotos`
--

CREATE TABLE `fotos` (
  `IdFoto` int(11) NOT NULL,
  `Titulo` varchar(150) NOT NULL,
  `Foto` varchar(255) NOT NULL,
  `Alternativo` varchar(255) NOT NULL,
  `Anuncio` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `fotos`
--

INSERT INTO `fotos` (`IdFoto`, `Titulo`, `Foto`, `Alternativo`, `Anuncio`) VALUES
(1, 'Cocina equipada', 'img/anuncio1_cocina.jpg', 'Cocina moderna con encimera y electrodomésticos', 11),
(2, 'Dormitorio principal', 'img/anuncio1_hab.jpg', 'Dormitorio luminoso con armario empotrado', 11),
(3, 'Vistas desde la terraza', 'img/anuncio2_terraza.jpg', 'Vista panorámica desde la terraza del ático', 12),
(4, 'Salón comedor', 'img/anuncio2_salon.jpg', 'Salón amplio con acceso directo a la terraza', 12),
(5, 'Zona de trabajo', 'img/anuncio6_oficina.jpg', 'Espacio de trabajo diáfano con mesas y luz natural', 16),
(6, 'Patio interior', 'img/anuncio8_patio.jpg', 'Patio exterior con plantas y zona de descanso', 18);

-- --------------------------------------------------------

--
-- Table structure for table `mensajes`
--

CREATE TABLE `mensajes` (
  `IdMensaje` int(11) NOT NULL,
  `TMensaje` smallint(6) NOT NULL,
  `Texto` varchar(4000) NOT NULL,
  `Anuncio` int(11) NOT NULL,
  `UsuOrigen` int(11) NOT NULL,
  `UsuDestino` int(11) NOT NULL,
  `FRegistro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `mensajes`
--

INSERT INTO `mensajes` (`IdMensaje`, `TMensaje`, `Texto`, `Anuncio`, `UsuOrigen`, `UsuDestino`, `FRegistro`) VALUES
(1, 1, 'Hola, ¿sigue disponible el piso en el centro de Alicante para entrar en diciembre?', 11, 6, 5, '2026-11-11 09:20:00'),
(2, 2, 'Buenas, me gustaría visitar el ático esta semana por la tarde si es posible.', 12, 7, 5, '2026-11-13 16:45:00'),
(3, 1, '¿La plaza de garaje permite coche grande y moto?', 13, 5, 6, '2026-11-15 10:10:00'),
(4, 3, 'Te hago una oferta de 900 € mensuales si el contrato es de larga duración.', 14, 8, 6, '2026-11-17 15:00:00'),
(5, 2, 'Quisiera solicitar una cita para ver la oficina de Madrid la próxima semana.', 16, 5, 6, '2026-11-21 08:30:00'),
(6, 1, 'Hola, ¿el precio del apartamento en Lyon incluye gastos de comunidad?', 17, 5, 7, '2026-11-23 17:10:00');

-- --------------------------------------------------------

--
-- Table structure for table `paises`
--

CREATE TABLE `paises` (
  `IdPais` int(11) NOT NULL,
  `NomPais` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `paises`
--

INSERT INTO `paises` (`IdPais`, `NomPais`) VALUES
(1, 'España'),
(2, 'Francia'),
(3, 'Portugal'),
(7, 'Rusia');

-- --------------------------------------------------------

--
-- Table structure for table `solicitudes`
--

CREATE TABLE `solicitudes` (
  `IdSolicitud` int(11) NOT NULL,
  `Anuncio` int(11) NOT NULL,
  `Texto` varchar(4000) NOT NULL,
  `Nombre` varchar(200) NOT NULL,
  `Email` varchar(254) NOT NULL,
  `Direccion` varchar(255) NOT NULL,
  `Telefono` varchar(20) NOT NULL,
  `Color` varchar(50) NOT NULL,
  `Copias` int(11) NOT NULL,
  `Resolucion` int(11) NOT NULL,
  `Fecha` date NOT NULL,
  `IColor` tinyint(1) NOT NULL DEFAULT 0,
  `IPrecio` tinyint(1) NOT NULL DEFAULT 0,
  `FRegistro` timestamp NOT NULL DEFAULT current_timestamp(),
  `Coste` decimal(8,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tiposanuncios`
--

CREATE TABLE `tiposanuncios` (
  `IdTAnuncio` smallint(6) NOT NULL,
  `NomTAnuncio` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tiposanuncios`
--

INSERT INTO `tiposanuncios` (`IdTAnuncio`, `NomTAnuncio`) VALUES
(1, 'Venta'),
(2, 'Alquiler');

-- --------------------------------------------------------

--
-- Table structure for table `tiposmensajes`
--

CREATE TABLE `tiposmensajes` (
  `IdTMensaje` smallint(6) NOT NULL,
  `NomTMensaje` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tiposmensajes`
--

INSERT INTO `tiposmensajes` (`IdTMensaje`, `NomTMensaje`) VALUES
(1, 'Más información'),
(2, 'Solicitar una cita'),
(3, 'Comunicar una oferta');

-- --------------------------------------------------------

--
-- Table structure for table `tiposviviendas`
--

CREATE TABLE `tiposviviendas` (
  `IdTVivienda` smallint(6) NOT NULL,
  `NomTVivienda` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tiposviviendas`
--

INSERT INTO `tiposviviendas` (`IdTVivienda`, `NomTVivienda`) VALUES
(1, 'Obra nueva'),
(2, 'Vivienda'),
(3, 'Oficina'),
(4, 'Local'),
(5, 'Garaje');

-- --------------------------------------------------------

--
-- Table structure for table `usuarios`
--

CREATE TABLE `usuarios` (
  `IdUsuario` int(11) NOT NULL,
  `NomUsuario` varchar(15) NOT NULL,
  `Clave` varchar(255) NOT NULL,
  `Email` varchar(254) NOT NULL,
  `Sexo` tinyint(4) NOT NULL,
  `FNacimiento` date NOT NULL,
  `Ciudad` varchar(100) NOT NULL,
  `Pais` int(11) NOT NULL,
  `Foto` varchar(255) DEFAULT NULL,
  `FRegistro` timestamp NOT NULL DEFAULT current_timestamp(),
  `Estilo` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `usuarios`
--

INSERT INTO `usuarios` (`IdUsuario`, `NomUsuario`, `Clave`, `Email`, `Sexo`, `FNacimiento`, `Ciudad`, `Pais`, `Foto`, `FRegistro`, `Estilo`) VALUES
(1, 'Todbuzz', '$2y$10$eqG2HIc4aGj2fpf4Bw4hFeRqZf0xpcPiyfHbUt/Ps1zaPOQLSrw/O', 'toti@gmail.com', 1, '2007-03-07', 'Aclicante', 1, NULL, '2026-11-26 17:28:39', 1),
(3, 'AutoPico', '$2y$10$ff9eRpvT847kFMR6vjXeCutKIQL0fgV8lO.ZcOLrAdrb.Z6zA/pmK', 'auto@gmail.com', 0, '2007-03-07', 'Aclicante', 2, NULL, '2026-11-26 17:29:57', 1),
(4, 'MrBukiko', '$2y$10$uljmaHJb9tAm6p/oY4r4fer2KDVYi7nZhpg3biVjmXswEaVncQGgC', 'curtis@gmail.com', 2, '1995-11-05', 'Aclicante', 3, 'img/perfiles/MrBukiko_6b086dbaaef1c.png', '2026-11-26 17:34:50', 1),
(5, 'ana_garcia', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'ana.garcia@ejemplo.es', 2, '1996-04-15', 'Alicante', 1, 'img/pfp.jpg', '2026-10-01 08:15:00', 1),
(6, 'carlos_ruiz', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'carlos.ruiz@ejemplo.es', 1, '1992-08-22', 'Madrid', 1, NULL, '2026-10-05 12:30:00', 2),
(7, 'lucia_martin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'lucia.martin@ejemplo.fr', 2, '1998-11-03', 'Lyon', 2, NULL, '2026-10-12 07:00:00', 3),
(8, 'miguel_silva', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'miguel.silva@ejemplo.pt', 1, '1990-01-29', 'Oporto', 3, NULL, '2026-10-20 16:45:00', 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `anuncios`
--
ALTER TABLE `anuncios`
  ADD PRIMARY KEY (`IdAnuncio`),
  ADD KEY `fk_anuncios_tanuncio` (`TAnuncio`),
  ADD KEY `fk_anuncios_tvivienda` (`TVivienda`),
  ADD KEY `fk_anuncios_pais` (`Pais`),
  ADD KEY `fk_anuncios_usuario` (`Usuario`);

--
-- Indexes for table `estilos`
--
ALTER TABLE `estilos`
  ADD PRIMARY KEY (`IdEstilo`);

--
-- Indexes for table `fotos`
--
ALTER TABLE `fotos`
  ADD PRIMARY KEY (`IdFoto`),
  ADD KEY `fk_fotos_anuncio` (`Anuncio`);

--
-- Indexes for table `mensajes`
--
ALTER TABLE `mensajes`
  ADD PRIMARY KEY (`IdMensaje`),
  ADD KEY `fk_mensajes_tmensaje` (`TMensaje`),
  ADD KEY `fk_mensajes_anuncio` (`Anuncio`),
  ADD KEY `fk_mensajes_origen` (`UsuOrigen`),
  ADD KEY `fk_mensajes_destino` (`UsuDestino`);

--
-- Indexes for table `paises`
--
ALTER TABLE `paises`
  ADD PRIMARY KEY (`IdPais`);

--
-- Indexes for table `solicitudes`
--
ALTER TABLE `solicitudes`
  ADD PRIMARY KEY (`IdSolicitud`),
  ADD KEY `fk_solicitudes_anuncio` (`Anuncio`);

--
-- Indexes for table `tiposanuncios`
--
ALTER TABLE `tiposanuncios`
  ADD PRIMARY KEY (`IdTAnuncio`);

--
-- Indexes for table `tiposmensajes`
--
ALTER TABLE `tiposmensajes`
  ADD PRIMARY KEY (`IdTMensaje`);

--
-- Indexes for table `tiposviviendas`
--
ALTER TABLE `tiposviviendas`
  ADD PRIMARY KEY (`IdTVivienda`);

--
-- Indexes for table `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`IdUsuario`),
  ADD UNIQUE KEY `NomUsuario` (`NomUsuario`),
  ADD KEY `fk_usuarios_pais` (`Pais`),
  ADD KEY `fk_usuarios_estilo` (`Estilo`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `anuncios`
--
ALTER TABLE `anuncios`
  MODIFY `IdAnuncio` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `estilos`
--
ALTER TABLE `estilos`
  MODIFY `IdEstilo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `fotos`
--
ALTER TABLE `fotos`
  MODIFY `IdFoto` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `mensajes`
--
ALTER TABLE `mensajes`
  MODIFY `IdMensaje` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `paises`
--
ALTER TABLE `paises`
  MODIFY `IdPais` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `solicitudes`
--
ALTER TABLE `solicitudes`
  MODIFY `IdSolicitud` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tiposanuncios`
--
ALTER TABLE `tiposanuncios`
  MODIFY `IdTAnuncio` smallint(6) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tiposmensajes`
--
ALTER TABLE `tiposmensajes`
  MODIFY `IdTMensaje` smallint(6) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tiposviviendas`
--
ALTER TABLE `tiposviviendas`
  MODIFY `IdTVivienda` smallint(6) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `IdUsuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `anuncios`
--
ALTER TABLE `anuncios`
  ADD CONSTRAINT `fk_anuncios_pais` FOREIGN KEY (`Pais`) REFERENCES `paises` (`IdPais`),
  ADD CONSTRAINT `fk_anuncios_tanuncio` FOREIGN KEY (`TAnuncio`) REFERENCES `tiposanuncios` (`IdTAnuncio`),
  ADD CONSTRAINT `fk_anuncios_tvivienda` FOREIGN KEY (`TVivienda`) REFERENCES `tiposviviendas` (`IdTVivienda`),
  ADD CONSTRAINT `fk_anuncios_usuario` FOREIGN KEY (`Usuario`) REFERENCES `usuarios` (`IdUsuario`) ON DELETE CASCADE;

--
-- Constraints for table `fotos`
--
ALTER TABLE `fotos`
  ADD CONSTRAINT `fk_fotos_anuncio` FOREIGN KEY (`Anuncio`) REFERENCES `anuncios` (`IdAnuncio`) ON DELETE CASCADE;

--
-- Constraints for table `mensajes`
--
ALTER TABLE `mensajes`
  ADD CONSTRAINT `fk_mensajes_anuncio` FOREIGN KEY (`Anuncio`) REFERENCES `anuncios` (`IdAnuncio`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_mensajes_destino` FOREIGN KEY (`UsuDestino`) REFERENCES `usuarios` (`IdUsuario`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_mensajes_origen` FOREIGN KEY (`UsuOrigen`) REFERENCES `usuarios` (`IdUsuario`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_mensajes_tmensaje` FOREIGN KEY (`TMensaje`) REFERENCES `tiposmensajes` (`IdTMensaje`);

--
-- Constraints for table `solicitudes`
--
ALTER TABLE `solicitudes`
  ADD CONSTRAINT `fk_solicitudes_anuncio` FOREIGN KEY (`Anuncio`) REFERENCES `anuncios` (`IdAnuncio`) ON DELETE CASCADE;

--
-- Constraints for table `usuarios`
--
ALTER TABLE `usuarios`
  ADD CONSTRAINT `fk_usuarios_estilo` FOREIGN KEY (`Estilo`) REFERENCES `estilos` (`IdEstilo`),
  ADD CONSTRAINT `fk_usuarios_pais` FOREIGN KEY (`Pais`) REFERENCES `paises` (`IdPais`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
