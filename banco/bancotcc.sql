-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 03/06/2024 às 13:59
-- Versão do servidor: 10.4.28-MariaDB
-- Versão do PHP: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `bancotcc`
CREATE DATABASE IF NOT EXISTS `bancotcc`;
USE `bancotcc`;

-- --------------------------------------------------------

--
-- Estrutura para tabela `equipes`
--

CREATE TABLE `equipes` (
  `id` int(11) NOT NULL,
  `nome` varchar(100) DEFAULT NULL,
  `coach` varchar(100) DEFAULT NULL,
  `participantes` bigint(24) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `posts`
--

CREATE TABLE `posts` (
  `id` int(100) NOT NULL,
  `postId` bigint(19) NOT NULL,
  `usuarioId` bigint(19) NOT NULL,
  `post` text NOT NULL,
  `temImg` tinyint(1) NOT NULL,
  `Img` varchar(500) NOT NULL,
  `comentarios` int(11) NOT NULL,
  `curtidas` int(11) NOT NULL,
  `data` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Despejando dados para a tabela `posts`
--

INSERT INTO `posts` (`id`, `postId`, `usuarioId`, `post`, `temImg`, `Img`, `comentarios`, `curtidas`, `data`) VALUES
(1, 905724349, 4866, 'Primeiro post', 0, '', 0, 0, '2024-06-03 01:30:11'),
(2, 77656, 4866, 'Segundo post', 0, '', 0, 0, '2024-06-03 01:40:45'),
(3, 8545, 4866, 'Terceiro post', 0, '', 0, 0, '2024-06-03 01:40:50'),
(4, 92969407, 4866, 'Quarto post', 0, '', 0, 0, '2024-06-03 01:43:35'),
(5, 4140579, 4866, 'Quinto post', 0, '', 0, 0, '2024-06-03 01:44:05'),
(6, 9695148, 73882259, 'Primeiro post', 0, '', 0, 0, '2024-06-03 02:15:27'),
(7, 45403470, 73882259, 'Segundo post', 0, '', 0, 0, '2024-06-03 02:40:28');

-- --------------------------------------------------------

--
-- Estrutura para tabela `torneios`
--

CREATE TABLE `torneios` (
  `id` int(11) NOT NULL,
  `nome` varchar(100) DEFAULT NULL,
  `data_torneio` datetime DEFAULT NULL,
  `descricao` varchar(500) DEFAULT NULL,
  `premio` varchar(100) DEFAULT NULL,
  `participantes` bigint(64) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `usuarioId` bigint(19) NOT NULL,
  `usuarioUrl` varchar(1000) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `sobrenome` varchar(100) NOT NULL,
  `genero` varchar(15) NOT NULL,
  `email` varchar(100) NOT NULL,
  `senha` varchar(32) NOT NULL,
  `imagem` varchar(1000) DEFAULT NULL,
  `interesse` varchar(500) NOT NULL,
  `biografia` varchar(500) DEFAULT NULL,
  `data` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Despejando dados para a tabela `usuarios`
--

INSERT INTO `usuarios` (`id`, `usuarioId`, `usuarioUrl`, `nome`, `sobrenome`, `genero`, `email`, `senha`, `imagem`, `interesse`, `biografia`, `data`) VALUES
(1, 51608927987951, 'user51608927987951', 'Cade', 'o contexto?', '0', 'teste@gmail.com', '123', 'uploads/51608927987951/qA6Sw4EGJGoZjzWCFh3n', 'zzzzzz', 'bbbbbb', '2024-06-02 07:28:07'),
(2, 876734432, 'user876734432', 'teste2', '', '0', 'teste2@gmail.com', '123', 'img/avatarpadrao.png', '', NULL, '2024-06-02 07:28:07'),
(3, 4866, 'user4866', 'Novo', 'Nome', '1', 'teste5@gmail.com', '123', 'uploads/202262117650.png', 'Lolzin, Genshin, Honkai, MHW, YGO MD', 'Cartinhas', '2024-06-02 09:26:26'),
(4, 73882259, 'user73882259', 'Iury', 'D S Lima', 'Masculino', 'teste4@gmail.com', '123', 'uploads//lXFeMUC5RxQOv0Bk7nXy', 'Genshi', 'Cartinhas', '2024-06-03 02:15:04');

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `equipes`
--
ALTER TABLE `equipes`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `posts`
--
ALTER TABLE `posts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `postId` (`postId`),
  ADD KEY `usuarioId` (`usuarioId`),
  ADD KEY `curtidas` (`curtidas`),
  ADD KEY `comentarios` (`comentarios`),
  ADD KEY `temImg` (`temImg`);
ALTER TABLE `posts` ADD FULLTEXT KEY `post` (`post`);

--
-- Índices de tabela `torneios`
--
ALTER TABLE `torneios`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `equipes`
--
ALTER TABLE `equipes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `posts`
--
ALTER TABLE `posts`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de tabela `torneios`
--
ALTER TABLE `torneios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
