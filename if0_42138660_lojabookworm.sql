-- phpMyAdmin SQL Dump
-- version 4.9.0.1
-- https://www.phpmyadmin.net/
--
-- Host: sql206.infinityfree.com
-- Generation Time: Jun 17, 2026 at 08:26 AM
-- Server version: 11.4.12-MariaDB
-- PHP Version: 7.2.22

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `if0_42138660_lojabookworm`
--

-- --------------------------------------------------------

--
-- Table structure for table `compra`
--

CREATE TABLE `compra` (
  `idcompra` int(11) NOT NULL,
  `idleitor` int(11) NOT NULL,
  `idlivro` int(11) NOT NULL,
  `quantidade` int(11) NOT NULL DEFAULT 1,
  `valor_unitario` decimal(10,2) NOT NULL,
  `valor_total` decimal(10,2) NOT NULL,
  `data_compra` datetime DEFAULT current_timestamp(),
  `forma_pagamento` varchar(20) DEFAULT NULL,
  `endereco_entrega` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `compra`
--

INSERT INTO `compra` (`idcompra`, `idleitor`, `idlivro`, `quantidade`, `valor_unitario`, `valor_total`, `data_compra`, `forma_pagamento`, `endereco_entrega`) VALUES
(1, 3, 8, 1, '26.02', '26.02', '2026-06-09 13:58:03', 'pix', 'Rua Prazeres LT 94'),
(2, 3, 11, 12, '16.90', '202.80', '2026-06-09 13:58:45', 'pix', 'Rua Prazeres LT 94'),
(3, 3, 11, 1, '16.90', '16.90', '2026-06-09 13:59:05', 'pix', 'Rua Prazeres LT 94'),
(4, 3, 11, 1, '16.90', '16.90', '2026-06-09 14:38:52', 'pix', 'Rua Prazeres LT 94'),
(5, 4, 8, 1, '26.02', '26.02', '2026-06-10 07:44:03', 'pix', 'Rua São Miguel 500'),
(6, 4, 5, 1, '34.23', '34.23', '2026-06-12 10:29:57', 'pix', 'Rua São Miguel 500'),
(7, 4, 18, 4, '85.00', '340.00', '2026-06-12 10:50:01', 'pix', 'Rua São Miguel 500'),
(8, 1, 11, 5, '16.90', '84.50', '2026-06-17 05:26:01', 'cartao', 'Rua Prazeres LT 94');

-- --------------------------------------------------------

--
-- Table structure for table `item_compra`
--

CREATE TABLE `item_compra` (
  `iditem` int(11) NOT NULL,
  `idcompra` int(11) NOT NULL,
  `idlivro` int(11) NOT NULL,
  `quantidade` int(11) NOT NULL DEFAULT 1,
  `preco_unitario` decimal(10,2) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `leitor`
--

CREATE TABLE `leitor` (
  `idleitor` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `cpf` varchar(14) NOT NULL DEFAULT '',
  `email` varchar(100) NOT NULL,
  `senha` varchar(255) NOT NULL,
  `tipo` varchar(20) NOT NULL DEFAULT 'cliente',
  `telefone` varchar(20) DEFAULT NULL,
  `endereco` varchar(255) DEFAULT NULL,
  `data_cadastro` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `leitor`
--

INSERT INTO `leitor` (`idleitor`, `nome`, `cpf`, `email`, `senha`, `tipo`, `telefone`, `endereco`, `data_cadastro`) VALUES
(1, 'Administrador', '', 'admin@bookworm.com', '$2y$12$ZXJ6TAEVoDJmtm0SG.nMGejWyqoKAUexFtZYTB7eTHIHcbOrmDGQC', 'admin', '', '', '2026-05-31 11:43:02'),
(2, 'miguel', '', 'miguelcostamukim@gmail.com', '$2y$10$4GWhSOA7OoKjxPbiFtemdOzGdIFQmebHfFDXFG1AUgsCIxsB4qtA6', 'cliente', '21974952525', 'rua dorival 123 rio de janeiro', '2026-06-01 16:15:18'),
(3, 'Heytor', '', 'heytorkrdozo56@gmail.com', '$2y$10$W.LyfnJHp17z7ZRQxsk0ce3lSWQhEbmLXGnHIOylC/DHlh89RbaMu', 'cliente', '21996941881', 'Rua Prazeres LT 94', '2026-06-09 13:57:49'),
(4, 'Giovanna', '', '1250114420@veigadealmeida.edu.br', '$2y$10$A.Ym/FMBN.UQK3y.atSVku6Shhj3BKQLi720/28iAVYaSssTLTV.S', 'cliente', '21 993754265', 'Rua São Miguel 500', '2026-06-10 07:42:08');

-- --------------------------------------------------------

--
-- Table structure for table `livro`
--

CREATE TABLE `livro` (
  `idlivro` int(11) NOT NULL,
  `titulo` varchar(150) NOT NULL,
  `autor` varchar(100) NOT NULL,
  `descricao` text DEFAULT NULL,
  `categoria` varchar(80) NOT NULL DEFAULT 'Geral',
  `editora` varchar(100) DEFAULT NULL,
  `ano_publicacao` year(4) DEFAULT NULL,
  `genero` varchar(80) DEFAULT NULL,
  `tipo_livro` enum('livro','manga') NOT NULL DEFAULT 'livro',
  `preco` decimal(10,2) NOT NULL,
  `estoque` int(11) NOT NULL DEFAULT 0,
  `imagem` varchar(255) NOT NULL DEFAULT 'img/sem-capa.svg',
  `data_cadastro` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `livro`
--

INSERT INTO `livro` (`idlivro`, `titulo`, `autor`, `descricao`, `categoria`, `editora`, `ano_publicacao`, `genero`, `tipo_livro`, `preco`, `estoque`, `imagem`, `data_cadastro`) VALUES
(1, 'Duna', 'Frank Herbert', 'Uma história épica em um planeta desértico, cheia de política, religião, guerra, ecologia e disputa pelo controle da especiaria.', 'Ficção Científica', NULL, NULL, NULL, 'livro', '71.24', 15, 'img/uploads/livros/livro_20260601_182127_d4636b529341ae5b.png', '2026-06-01 15:21:27'),
(2, 'Project Hail Mary', 'Andy Weir', 'Um astronauta acorda sozinho no espaço, sem memória completa, e precisa resolver um problema científico para tentar salvar a Terra.', 'Ficção Científica', NULL, NULL, NULL, 'livro', '93.47', 12, 'img/uploads/livros/livro_20260601_182449_d2981fe4352c7c35.png', '2026-06-01 15:24:49'),
(3, 'O Hobbit', 'J. R. R. Tolkien', 'Bilbo Bolseiro sai de sua vida tranquila para uma aventura com Gandalf e anões, enfrentando perigos e criaturas da Terra-média.', 'Fantasia', NULL, NULL, NULL, 'livro', '33.05', 30, 'img/uploads/livros/livro_20260601_183043_fa9818b89f23372d.png', '2026-06-01 15:30:43'),
(4, 'O Circo da Noite', 'Erin Morgenstern', 'Um circo mágico que aparece sem aviso serve de palco para mistério, magia, rivalidade e romance.', 'Fantasia', NULL, NULL, NULL, 'livro', '76.00', 12, 'img/uploads/livros/livro_20260601_184313_13229b4ac9303e1f.png', '2026-06-01 15:43:13'),
(5, 'A Culpa é das Estrelas', 'John Green', 'Drama romântico sobre dois jovens que lidam com doença, amor, medo e vontade de viver algo marcante.', 'Drama', NULL, NULL, NULL, 'livro', '34.23', 21, 'img/uploads/livros/livro_20260601_184706_7a323ddbff6d5555.png', '2026-06-01 15:47:06'),
(6, 'Um Homem Chamado Ove', 'Fredrik Backman', 'Um homem rabugento e solitário começa a mudar quando novos vizinhos entram em sua vida. É emotivo, engraçado e humano.', 'Drama', NULL, NULL, NULL, 'livro', '47.00', 17, 'img/uploads/livros/livro_20260601_184740_0136f0a307ee4fd8.png', '2026-06-01 15:47:40'),
(7, 'Orgulho e Preconceito', 'Jane Austen', 'Clássico sobre Elizabeth Bennet e Sr. Darcy, com críticas sociais, mal-entendidos, orgulho, julgamento e romance.', 'Romance', NULL, NULL, NULL, 'livro', '37.42', 0, 'img/uploads/livros/livro_20260601_185226_398672c91a182748.jpg', '2026-06-01 15:52:26'),
(8, 'Como Eu Era Antes de Você', 'Jojo Moyes', 'Louisa Clark aceita um trabalho como cuidadora e acaba vivendo uma relação que muda sua forma de enxergar a vida.', 'Romance', NULL, NULL, NULL, 'livro', '26.02', 10, 'img/uploads/livros/livro_20260601_185346_02576e65d7730a9b.jpg', '2026-06-01 15:53:46'),
(9, 'Hábitos Atômicos', 'James Clear', 'Ensina como criar bons hábitos e diminuir maus hábitos usando mudanças pequenas e constantes.', 'Habilidade Pessoal', NULL, NULL, NULL, 'livro', '33.11', 10, 'img/uploads/livros/livro_20260601_185520_22af176e5abb9da2.jpg', '2026-06-01 15:54:53'),
(10, 'Os 7 Hábitos das Pessoas Altamente Eficazes', 'Stephen Covey', 'Livro de desenvolvimento pessoal focado em disciplina, responsabilidade, visão de futuro e melhoria pessoal/profissional.', 'Habilidade Pessoal', NULL, NULL, NULL, 'livro', '45.75', 13, 'img/uploads/livros/livro_20260601_185748_6de83b7d04b20344.jpg', '2026-06-01 15:57:48'),
(11, 'Como Fazer Amigos e Influenciar Pessoas', 'Dale Carnegie', 'Ensina princípios de convivência, comunicação, influência positiva e relacionamento com pessoas.', 'Social', NULL, NULL, NULL, 'livro', '16.90', 1, 'img/uploads/livros/livro_20260601_185924_b93032e33078a288.jpg', '2026-06-01 15:59:24'),
(12, 'Comunicação Não Violenta', 'Marshall B. Rosenberg', 'Ensina a conversar melhor usando observação, sentimentos, necessidades e pedidos, evitando conflitos desnecessários.', 'Social', NULL, NULL, NULL, 'livro', '35.14', 24, 'img/uploads/livros/livro_20260601_190105_280127d6dd98b164.jpg', '2026-06-01 16:01:04'),
(13, 'Por que Nós Dormimos', 'Matthew Walker', 'Explica a importância do sono para aprendizado, humor, energia, hormônios e saúde geral.', 'Saúde', NULL, NULL, NULL, 'livro', '37.17', 21, 'img/uploads/livros/livro_20260609_172042_671221c91849a969.jpg', '2026-06-01 16:03:13'),
(14, 'Outlive', 'Peter Attia', 'Fala sobre longevidade, prevenção, saúde física, cognitiva e emocional, com foco em viver mais e melhor.', 'Saúde', NULL, NULL, NULL, 'livro', '54.58', 21, 'img/uploads/livros/livro_20260609_172018_cec505506977d9d3.jpg', '2026-06-01 16:03:52'),
(15, 'Fixe o Conhecimento', 'Peter C. Brown, Henry Roediger III e Mark McDaniel', 'Mostra métodos de estudo mais eficientes, como testes práticos, revisão espaçada e aprendizagem ativa.', 'Estudo', NULL, NULL, NULL, 'livro', '78.92', 23, 'img/uploads/livros/livro_20260609_171957_555d43edecf38565.jpg', '2026-06-01 16:05:45'),
(16, 'Trabalho Focado', 'Cal Newport', 'Ensina como desenvolver concentração profunda, evitar distrações e produzir melhor em menos tempo.', 'Estudo', NULL, NULL, NULL, 'livro', '71.56', 10, 'img/uploads/livros/livro_20260609_172118_a341b6e137734005.jpg', '2026-06-01 16:06:20'),
(17, 'Frieren: Beyond Journey\'s End', 'Kanehito Yamada, Tsukasa Abe', 'Depois que o grupo de heróis derrota o Rei Demônio, a elfa Frieren continua viva por muito mais tempo que seus companheiros. A história é uma fantasia mais calma e emocional, falando sobre tempo, perdas, memórias e o valor das relações.', 'Mangá', NULL, NULL, NULL, 'manga', '43.99', 21, 'img/uploads/livros/livro_20260609_172009_d1c4bf5499c1a362.jpg', '2026-06-01 16:11:23'),
(18, 'Solo Leveling', 'Chugong, Jang Sung-rak', 'Jinwoo Sung é conhecido como um dos caçadores mais fracos, mas sua vida muda depois de uma dungeon perigosa. É um manhwa de ação, fantasia e evolução de poder, com foco em ficar cada vez mais forte.', 'Manhwa', NULL, NULL, NULL, 'manga', '85.00', 17, 'img/uploads/livros/livro_20260609_172027_45c3fcf3b7a19985.jpg', '2026-06-01 16:15:21'),
(19, 'That Time I Got Reincarnated as a Slime', 'Fuse, Taiki Kawakami', 'Um homem comum morre e renasce em outro mundo como um slime. Apesar de parecer fraco, ele ganha habilidades especiais e começa a crescer em um mundo de fantasia estilo RPG.', 'Mangá', NULL, NULL, NULL, 'manga', '29.90', 10, 'img/uploads/livros/livro_20260609_172127_ea70d71410946d00.jpg', '2026-06-01 16:18:40'),
(20, 'A Sign of Affection', 'Suu Morishita', 'Romance sobre Yuki, uma estudante universitária surda, que conhece Itsuomi e começa a descobrir uma relação nova, delicada e cheia de comunicação. É mais focado em romance, sentimentos e amadurecimento.', 'Mangá', NULL, NULL, NULL, 'manga', '70.00', 12, 'img/uploads/livros/livro_20260609_171945_135944e040391b18.jpg', '2026-06-01 16:19:21'),
(21, 'Spy x Family', 'Tatsuya Endo', 'Twilight, um espião, precisa formar uma família falsa para uma missão. O problema é que a \"esposa\" é uma assassina e a \"filha\" é telepata. Mistura ação, comédia, família e romance leve.', 'Mangá', NULL, NULL, NULL, 'manga', '40.90', 11, 'img/uploads/livros/livro_20260609_172107_a7e885e6df853456.png', '2026-06-01 16:20:09');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `compra`
--
ALTER TABLE `compra`
  ADD PRIMARY KEY (`idcompra`),
  ADD KEY `fk_compra_leitor` (`idleitor`),
  ADD KEY `fk_compra_livro` (`idlivro`);

--
-- Indexes for table `item_compra`
--
ALTER TABLE `item_compra`
  ADD PRIMARY KEY (`iditem`),
  ADD KEY `idcompra` (`idcompra`),
  ADD KEY `idlivro` (`idlivro`);

--
-- Indexes for table `leitor`
--
ALTER TABLE `leitor`
  ADD PRIMARY KEY (`idleitor`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `livro`
--
ALTER TABLE `livro`
  ADD PRIMARY KEY (`idlivro`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `compra`
--
ALTER TABLE `compra`
  MODIFY `idcompra` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `item_compra`
--
ALTER TABLE `item_compra`
  MODIFY `iditem` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `leitor`
--
ALTER TABLE `leitor`
  MODIFY `idleitor` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `livro`
--
ALTER TABLE `livro`
  MODIFY `idlivro` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `compra`
--
ALTER TABLE `compra`
  ADD CONSTRAINT `fk_compra_leitor` FOREIGN KEY (`idleitor`) REFERENCES `leitor` (`idleitor`),
  ADD CONSTRAINT `fk_compra_livro` FOREIGN KEY (`idlivro`) REFERENCES `livro` (`idlivro`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
