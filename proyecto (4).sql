-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Servidor: bbdd
-- Tiempo de generación: 18-05-2026 a las 14:40:15
-- Versión del servidor: 5.7.44
-- Versión de PHP: 8.3.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `proyecto`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `AUTORES`
--

CREATE TABLE `AUTORES` (
  `ID` int(11) NOT NULL,
  `AUTOR` varchar(200) COLLATE utf8_bin NOT NULL,
  `FECHA_NACIMIENTO` date NOT NULL,
  `LUGAR_NACIMIENTO` varchar(200) COLLATE utf8_bin NOT NULL,
  `FECHA_DEFUNCION` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Volcado de datos para la tabla `AUTORES`
--

INSERT INTO `AUTORES` (`ID`, `AUTOR`, `FECHA_NACIMIENTO`, `LUGAR_NACIMIENTO`, `FECHA_DEFUNCION`) VALUES
(1, 'J. R. R. Tolkien', '1892-01-03', 'Bloemfontein', '1973-09-02'),
(2, 'Ernest Hemingway', '1899-07-21', 'Oak Park', '1961-07-02'),
(3, 'C. S. Lewis', '1898-11-29', 'Belfast', '1963-11-22'),
(4, 'Susan E. Hinton', '1948-07-22', 'Tulsa', NULL),
(5, 'J. K. Rowling', '1965-07-31', 'Yate', NULL),
(6, 'George R. R. Martin', '1948-09-20', 'Bayonne', NULL),
(7, 'Fred Uhlman', '1901-01-19', 'Stuttgart', '1985-04-11'),
(8, 'Joël Dicker', '1985-06-16', 'Ginebra', NULL),
(9, 'Mary Ann Shaffer', '1934-12-13', 'Martinsburg', '2008-02-16'),
(10, 'Patricia García-Rojo', '1984-09-24', 'Jaén', NULL),
(11, 'Mark Haddon', '1962-10-28', 'Northampton', NULL),
(12, 'Berlie Doherty', '1943-11-06', 'Knotty Ash', NULL),
(13, 'Jane Austen', '1775-12-16', 'Steventon', '1817-07-18'),
(14, 'Mitch Albom', '1958-05-23', 'Passaic', NULL),
(15, 'David Lozano', '1974-10-30', 'Zaragoza', NULL),
(16, 'María Menéndez-Ponte', '1962-01-01', 'Coruña', NULL),
(17, 'Gabriel García Márquez', '1927-03-06', 'Aracataca', '2014-04-17'),
(18, 'Patrick Rothfuss', '1973-06-06', 'Madison', NULL),
(19, 'Michael Ende', '1929-11-12', 'Garmisch-Partenkirchen', '1995-08-28'),
(20, 'Brandon Sanderson', '1975-12-19', 'Lincoln', NULL),
(21, 'Philip K. Dick', '1928-12-16', 'Illinois', '1982-03-02'),
(22, 'Carlos Ruiz Zafón', '1964-09-25', 'Barcelona', '2020-06-19'),
(23, 'Laura Gallego', '1977-10-11', 'Cuart de Poblet', NULL),
(24, 'R. L. Stevenson', '1850-11-13', 'Edimburgo', '1894-12-03'),
(25, 'Roald Dahl', '1916-09-13', 'Llandaff', '1990-11-23'),
(26, 'Scott Fitzgerald', '1986-09-26', 'Minnesota', '1940-12-21'),
(27, 'Ray Bradbury ', '1920-08-22', 'Illinois', '2012-06-05');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `CLIENTES`
--

CREATE TABLE `CLIENTES` (
  `ID` int(11) NOT NULL,
  `NOMBRE` varchar(100) COLLATE utf8_bin NOT NULL,
  `APELLIDOS` varchar(200) COLLATE utf8_bin NOT NULL,
  `DNI` varchar(10) COLLATE utf8_bin NOT NULL,
  `DIRECCION` text COLLATE utf8_bin NOT NULL,
  `POBLACION` varchar(50) COLLATE utf8_bin NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Volcado de datos para la tabla `CLIENTES`
--

INSERT INTO `CLIENTES` (`ID`, `NOMBRE`, `APELLIDOS`, `DNI`, `DIRECCION`, `POBLACION`) VALUES
(1, 'Pepe', 'Rodriguez ', '72563255N', 'calle jupiter,3', 'Murcia'),
(2, 'Cristian', 'Dos Anjos', '', '', ''),
(3, 'Hugo', 'Lopez', '', '', ''),
(4, 'Sergio', 'Partearroyo', '', '', ''),
(5, 'Pablo', 'Vetusta', '', '', ''),
(6, 'Lucia', 'Sanchez', '', '', ''),
(7, 'Clarita', 'Pardo', '', '', '');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `LIBROS`
--

CREATE TABLE `LIBROS` (
  `ID` int(20) NOT NULL,
  `TITULO` varchar(200) COLLATE utf8_bin DEFAULT NULL,
  `AUTOR_ID` int(20) DEFAULT NULL,
  `GENERO` varchar(200) COLLATE utf8_bin DEFAULT NULL,
  `EDITORIAL` varchar(200) COLLATE utf8_bin DEFAULT NULL,
  `PAGINAS` int(100) DEFAULT NULL,
  `AÑO` varchar(200) COLLATE utf8_bin DEFAULT NULL,
  `PRECIO` decimal(20,0) DEFAULT NULL,
  `RESERVADO` tinyint(1) NOT NULL,
  `IMAGEN` varchar(255) COLLATE utf8_bin DEFAULT NULL,
  `STOCK` int(11) DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Volcado de datos para la tabla `LIBROS`
--

INSERT INTO `LIBROS` (`ID`, `TITULO`, `AUTOR_ID`, `GENERO`, `EDITORIAL`, `PAGINAS`, `AÑO`, `PRECIO`, `RESERVADO`, `IMAGEN`, `STOCK`) VALUES
(1, 'El Señor de los anillos: La comunidad del anillo', 1, 'Fantástico', 'Minotauro', 488, '1954-01-01', 18, 0, NULL, 1),
(2, 'El viejo y el mar', 2, 'Novela', 'Debolsillo', 208, '1952-01-01', 11, 0, NULL, 1),
(3, 'Las Crónicas de Narnia: El león, la bruja y el armario', 3, 'Fantástico', 'Destino', 240, '1950-01-01', 15, 0, NULL, 1),
(4, 'Rebeldes', 4, 'Drama', 'Alfaguara', 224, '1967-01-01', 12, 0, NULL, 1),
(5, 'Harry Potter y la prisionero de Azkaban', 5, 'Fantástico', 'Salamandra', 264, '1999-01-01', 18, 0, NULL, 1),
(6, 'Canción de hielo y fuego: Juego de Tronos', 6, 'Fantástico', 'Planeta', 800, '1996-01-01', 20, 0, NULL, 1),
(7, 'Reencuentro', 7, 'Drama', 'Tusquets', 128, '1971-01-01', 10, 0, NULL, 1),
(8, 'La verdad sobre el caso Harry Quebert', 8, 'Policíaco', 'Alfaguara', 672, '2012-01-01', 13, 0, NULL, 1),
(9, 'La sociedad literaria y el pastel de piel de patata de Guernsey', 9, 'Novela epistolar', 'Salamandra', 274, '2007-01-01', 10, 0, NULL, 1),
(10, 'El mar', 10, 'Fantástico', 'SM', 260, '2015-01-01', 13, 0, NULL, 1),
(11, 'El curioso incidente del perro a medianoche', 11, 'Novela', 'Salamandra', 270, '2003-01-01', 10, 0, NULL, 1),
(12, 'La hija del mar', 12, 'Fantástico', 'SM', 112, '1996-01-01', 10, 0, NULL, 1),
(13, 'Orgullo y prejuicio', 13, 'Novela', 'Penguin', 448, '1813-01-01', 12, 0, NULL, 1),
(14, 'Martes con mi viejo profesor', 14, 'Novela biográfica', 'Maeva', 143, '1997-01-01', 13, 0, NULL, 1),
(15, 'Desconocidos', 15, 'Policíaco', 'Edebé', 221, '2018-01-01', 12, 0, NULL, 1),
(16, 'Nunca seré tu héroe', 16, 'Novela', 'SM', 192, '1998-01-01', 11, 0, NULL, 1),
(17, 'Crónica de una muerte anunciada', 17, 'Policíaco', 'Debolsillo', 156, '1981-01-01', 10, 0, NULL, 1),
(18, 'El nombre del viento', 18, 'Fantástico', 'Debolsillo', 880, '2007-01-01', 22, 0, NULL, 1),
(19, 'La historia interminable', 19, 'Fantástico', 'Alfaguara', 496, '1979-01-01', 15, 0, NULL, 1),
(20, 'La ley de la calle', 4, 'Drama', 'Alfaguara', 112, '1975-01-01', 10, 0, NULL, 1),
(21, 'Nacidos de la bruma: El imperio final', 20, 'Fantástico', 'Nova', 841, '2006-01-01', 20, 0, NULL, 1),
(22, '¿Sueñan los androides con ovejas eléctricas?', 21, 'Ciencia ficción', 'Minotauro', 272, '1968-01-01', 10, 0, NULL, 1),
(23, 'El príncipe de la niebla', 22, 'Fantástico', 'Edebé', 240, '1993-01-01', 14, 0, NULL, 1),
(24, 'La leyenda del rey errante', 23, 'Fantástico', 'SM', 560, '2004-01-01', 21, 0, NULL, 1),
(25, 'La isla del tesoro', 24, 'Aventuras', 'Edelvives', 288, '1883-01-01', 25, 0, NULL, 1),
(26, 'Matilda', 25, 'Infantil', 'Loqueleo', 288, '1988-01-01', 10, 0, NULL, 1),
(27, 'El gran Gatsby', 26, 'Drama', 'Austral', 224, '1925-01-01', 12, 0, NULL, 1),
(28, 'Fahrenheit 451', 27, 'Ciencia ficción', 'Debolsillo', 192, '1953-01-01', 13, 0, NULL, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `PELICULAS`
--

CREATE TABLE `PELICULAS` (
  `ID` int(20) NOT NULL,
  `TITULO` varchar(200) COLLATE utf8_bin DEFAULT NULL,
  `AÑO_ESTRENO` varchar(200) COLLATE utf8_bin DEFAULT NULL,
  `DIRECTOR` varchar(200) COLLATE utf8_bin DEFAULT NULL,
  `ACTORES` varchar(200) COLLATE utf8_bin DEFAULT NULL,
  `GENERO` varchar(200) COLLATE utf8_bin DEFAULT NULL,
  `TIPO_ADAPTACION` varchar(200) COLLATE utf8_bin DEFAULT NULL,
  `ADAPTACION_ID` varchar(200) COLLATE utf8_bin DEFAULT NULL,
  `RESERVADO` tinyint(1) NOT NULL,
  `IMAGEN` varchar(255) COLLATE utf8_bin DEFAULT NULL,
  `STOCK` int(11) DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Volcado de datos para la tabla `PELICULAS`
--

INSERT INTO `PELICULAS` (`ID`, `TITULO`, `AÑO_ESTRENO`, `DIRECTOR`, `ACTORES`, `GENERO`, `TIPO_ADAPTACION`, `ADAPTACION_ID`, `RESERVADO`, `IMAGEN`, `STOCK`) VALUES
(1, 'El editor de libros', '2016-01-01', 'Michael Grandage', 'Colin Firth, Jude Law, Nicole Kidman', 'Biografía', 'Película', NULL, 0, NULL, 1),
(2, 'La historia interminable', '1984-01-01', 'Wolfgang Petersen', 'Barret Oliver, Noah Hathaway, Moses Gunn', 'Fantasía', 'Película', '19', 0, NULL, 1),
(3, 'La ladrona de libros', '2013-01-01', 'Brian Percival', 'Sophie Nélisse, Geoffrey Rush, Emily Watson, Nico Liersch', 'Drama', 'Película', NULL, 1, NULL, 1),
(4, 'La bruja novata', '1971-01-01', 'Robert Stevenson', 'Angela Lansbury, David Tomlinson, Roddy McDowall', 'Fantasía', 'Película', NULL, 0, NULL, 1),
(5, 'Harry Potter y el prisionero de Azkaban', '2004-01-01', 'Alfonso Cuarón', 'Daniel Radcliffe, Rupert Grint, Emma Watson', 'Fantasía', 'Película', '5', 0, NULL, 1),
(6, 'El señor de los anillos: La comunidad del anillo', '2001-01-01', 'Peter Jackson', 'Elijah Wood, Ian McKellen, Viggo Mortensen', 'Fantasía', 'Película', '1', 0, NULL, 1),
(7, 'Charlie y la fábrica de chocolate', '2005-01-01', 'Tim Burton', 'Johnny Depp, Freddie Highmore, David Kelly, Deep Roy', 'Fantasía', 'Película', NULL, 0, NULL, 1),
(8, 'Las Crónicas de Narnia: El león, la bruja y el armario', '2005-01-01', 'Andrew Adamson', 'Georgie Henley, William Moseley, Skandar Keynes, Anna Popplewell, Tilda Swinton', 'Fantasía', 'Película', NULL, 0, NULL, 1),
(9, 'Rebeldes', '1983-01-01', 'Francis Ford Coppola', 'C. Thomas Howell, Matt Dillon, Ralph Macchio, Diane Lane, Rob Lowe, Patrick Swayze, Emilio Estévez, Tom Cruise', 'Drama', 'Película', '4', 0, NULL, 1),
(10, 'Juego de Tronos: Temporada 1', '2011-01-01', 'David Benioff, D.B. Weiss', 'Emilia Clarke, Kit Harington, Lena Headey, Peter Dinklage, Maisie Williams, Nikolaj Coster-Waldau, Sophie Turner', 'Fantasía', 'Serie', '6', 0, NULL, 1),
(11, 'La verdad sobre el caso Harry Quebert', '2018-01-01', 'Jean-Jacques Annaud', 'Patrick Dempsey, Ben Schnetzer, Kristine Froseth, Damon Wayans Jr.', 'Policíaco', 'Serie', '8', 0, NULL, 1),
(12, 'La sociedad literaria y el pastel de piel de patata de Guernsey', '2018-01-01', 'Mike Newell', 'Lily James, Michiel Huisman, Glen Powell, Jessica Brown Findlay, Matthew Goode', 'Drama', 'Película', '9', 0, NULL, 1),
(13, 'Orgullo y prejuicio', '2005-01-01', 'Joe Wright', 'Keira Knightley, Matthew Macfadyen, Brenda Blethyn, Donald Sutherland', 'Romance', 'Película', '13', 0, NULL, 1),
(14, 'Orgullo y prejuicio', '1995-01-01', 'Simon Langton', 'Colin Firth, Jennifer Ehle, David Bamber, Crispin Bonham-carter, Anna Chancellor', 'Romance', 'Serie', '13', 0, NULL, 1),
(15, 'Crónica de una muerte anunciada', '1987-01-01', 'Francesco Rosi', 'Anthony Delon, Rupert Everett, Lucía Bosé, Ornella Muti, Gian Maria Volonté', 'Drama', 'Película', NULL, 0, NULL, 1),
(16, 'La ley de la calle', '1983-01-01', 'Francis Ford Coppola', 'Matt Dillon, Mickey Rourke, Diane Lane, Dennis Hopper, Nicolas Cage', 'Drama', 'Película', '20', 0, NULL, 1),
(17, 'Blade Runner', '1982-01-01', 'Ridley Scott', 'Harrison Ford, Rutger Hauer, Sean Young, Daryl Hannah, Edward James Olmos', 'Ciencia ficción', 'Película', '22', 0, NULL, 1),
(18, 'La isla del tesoro', '1934-01-01', 'Victor Fleming', 'Jackie Cooper, Wallace Beery, Lewis Stone, Lionel Barrymore, Otto Kruger', 'Aventuras', 'Película', '25', 0, NULL, 1),
(19, 'La isla del tesoro', '1950-01-01', 'Byron Haskin', 'Bobby Driscoll, Robert Newton, Basil Sydney, Walter Fitzgerald, Denis O\'Dea', 'Aventuras', 'Película', '25', 0, NULL, 1),
(20, 'La isla del tesoro', '1990-01-01', 'Fraser Clarke Heston', 'Charlton Heston, Christian Bale, Oliver Reed, Christopher Lee, Richard Johnson', 'Aventuras', 'Serie', '25', 0, NULL, 1),
(21, 'Matilda', '1996-01-01', 'Danny DeVito', 'Mara Wilson, Danny DeVito, Rhea Perlman, Embeth Davidtz, Pam Ferris', 'Infantil', 'Película', NULL, 0, NULL, 1),
(22, 'Un mundo de fantasía', '1971-01-01', 'Mel Stuart', 'Gene Wilder, Jack Albertson, Peter Ostrum, Roy Kinnear, Michael Bollner', 'Infantil', 'Película', NULL, 0, NULL, 1),
(23, 'Por quién doblan las campanas', '1943-01-01', 'Sam Wood', 'Gary Cooper, Ingrid Bergman, Akim Tamiroff, Arturo de Córdova, Vladimir Sokoloff', 'Drama', 'Película', NULL, 0, NULL, 1),
(24, 'Harry Potter y el cáliz de fuego', '2005-01-01', 'Mike Newell', 'Daniel Radcliffe, Rupert Grint, Emma Watson, Robbie Coltrane, Michael Gambon', 'Fantasía', 'Película', NULL, 0, NULL, 1),
(25, 'El gran Gatsby', '1949-01-01', 'Elliott Nugent', 'Alan Ladd, Betty Field, Macdonald Carey, Ruth Hussey, Barry Sullivan', 'Drama', 'Película', '27', 0, NULL, 1),
(26, 'El gran Gatsby', '1974-01-01', 'Jack Clayton', 'Robert Redford, Mia Farrow, Bruce Dern, Karen Black, Scott Wilson', 'Drama', 'Película', '27', 0, NULL, 1),
(27, 'El gran Gatsby', '2000-01-01', 'Robert Markowitz', 'Mira Sorvino, Toby Stephens, Paul Rudd, Martin Donovan, Francie Swift', 'Drama', 'Serie', '27', 0, NULL, 1),
(28, 'El gran Gatsby', '2013-01-01', 'Baz Luhrmann', 'Leonardo DiCaprio, Tobey Maguire, Carey Mulligan, Joel Edgerton, Isla Fisher', 'Drama', 'Película', '27', 0, NULL, 1),
(29, 'Fahrenheit 451', '1966-01-01', 'François Truffaut', 'Julie Christie, Oskar Werner, Cyril Cusack, Anton Diffring, Jeremy Spenser, Ann Bell', 'Ciencia ficción', 'Película', '26', 0, NULL, 1),
(30, 'Fahrenheit 451', '2018-01-01', 'Ramin Bahrani', 'Michael B. Jordan, Michael Shannon, Sofia Boutella, Laura Harrier, Lilly Singh', 'Ciencia ficción', 'Película', '26', 0, NULL, 1),
(31, 'mar', '1971-01-01', 'rita', 'rita', 'novela', '', '', 0, NULL, 1),
(32, 'Rebeldes', '', '', '', 'novela', '', '', 0, NULL, 1),
(35, 'cars', '2006', '', '', '', '', '', 1, NULL, 1),
(36, 'shrek', '', '', '', '', '', '', 0, NULL, 1),
(38, 'up', '', '', '', '', '', '', 0, NULL, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `RESERVA`
--

CREATE TABLE `RESERVA` (
  `ID` int(100) NOT NULL,
  `ID_LIBRO` int(100) DEFAULT NULL,
  `ID_PELICULA` int(100) DEFAULT NULL,
  `FECHA_RESERVA` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Volcado de datos para la tabla `RESERVA`
--

INSERT INTO `RESERVA` (`ID`, `ID_LIBRO`, `ID_PELICULA`, `FECHA_RESERVA`) VALUES
(1, 1, NULL, '2026-05-05'),
(1, 1, NULL, '2026-05-05'),
(1, NULL, 4, '2026-05-05'),
(1, NULL, 1, '2026-05-05'),
(1, 1, NULL, '2026-05-05'),
(1, NULL, 1, '2026-05-05'),
(3, NULL, 1, '2026-05-05'),
(4, NULL, 3, '2026-05-07'),
(4, NULL, 35, '2026-05-07');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `USUARIOS`
--

CREATE TABLE `USUARIOS` (
  `ID` int(11) NOT NULL,
  `USER` varchar(20) COLLATE utf8_bin NOT NULL,
  `PASS` varchar(256) COLLATE utf8_bin NOT NULL,
  `NAME` varchar(100) COLLATE utf8_bin NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Volcado de datos para la tabla `USUARIOS`
--

INSERT INTO `USUARIOS` (`ID`, `USER`, `PASS`, `NAME`) VALUES
(1, 'libros', '36033babfb48ec64e197c97fb40d65e6c79f81e04c61aeccef3009e01645ab8d', 'sergio');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `AUTORES`
--
ALTER TABLE `AUTORES`
  ADD PRIMARY KEY (`ID`);

--
-- Indices de la tabla `CLIENTES`
--
ALTER TABLE `CLIENTES`
  ADD PRIMARY KEY (`ID`);

--
-- Indices de la tabla `LIBROS`
--
ALTER TABLE `LIBROS`
  ADD PRIMARY KEY (`ID`),
  ADD KEY `FK_LIBROS_AUTORES` (`AUTOR_ID`);

--
-- Indices de la tabla `PELICULAS`
--
ALTER TABLE `PELICULAS`
  ADD PRIMARY KEY (`ID`);

--
-- Indices de la tabla `RESERVA`
--
ALTER TABLE `RESERVA`
  ADD KEY `FK_RESERVAS_LIBROS` (`ID_LIBRO`),
  ADD KEY `RESERVAS_ibfk_1` (`ID`);

--
-- Indices de la tabla `USUARIOS`
--
ALTER TABLE `USUARIOS`
  ADD PRIMARY KEY (`ID`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `AUTORES`
--
ALTER TABLE `AUTORES`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT de la tabla `CLIENTES`
--
ALTER TABLE `CLIENTES`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `LIBROS`
--
ALTER TABLE `LIBROS`
  MODIFY `ID` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT de la tabla `PELICULAS`
--
ALTER TABLE `PELICULAS`
  MODIFY `ID` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT de la tabla `USUARIOS`
--
ALTER TABLE `USUARIOS`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `LIBROS`
--
ALTER TABLE `LIBROS`
  ADD CONSTRAINT `FK_LIBROS_AUTORES` FOREIGN KEY (`AUTOR_ID`) REFERENCES `AUTORES` (`ID`),
  ADD CONSTRAINT `FK_LIBROS_PELICULAS` FOREIGN KEY (`ID`) REFERENCES `PELICULAS` (`ID`);

--
-- Filtros para la tabla `RESERVA`
--
ALTER TABLE `RESERVA`
  ADD CONSTRAINT `FK_RESERVAS_LIBROS` FOREIGN KEY (`ID_LIBRO`) REFERENCES `LIBROS` (`ID`),
  ADD CONSTRAINT `FK_RESERVA_PELICULAS` FOREIGN KEY (`ID`) REFERENCES `PELICULAS` (`ID`),
  ADD CONSTRAINT `RESERVAS_ibfk_1` FOREIGN KEY (`ID`) REFERENCES `CLIENTES` (`ID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
