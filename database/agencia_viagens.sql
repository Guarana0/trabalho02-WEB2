-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 16/11/2026 às 18:20
-- Versão do servidor: 10.4.32-MariaDB
-- Versão do PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;


CREATE TABLE `categorias` (
  `id` int(11) NOT NULL,
  `nome` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


INSERT INTO `categorias` (`id`, `nome`) VALUES
(1, 'cidade'),
(3, 'natureza'),
(2, 'praia');


CREATE TABLE `pacotes` (
  `id` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `descricao` text NOT NULL,
  `valor` decimal(10,2) NOT NULL,
  `imagem` varchar(255) NOT NULL,
  `disponivel` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


INSERT INTO `pacotes` (`id`, `nome`, `descricao`, `valor`, `imagem`, `disponivel`) VALUES
(1, 'Salvador', 'Mergulhe na essência baiana! O epicentro cultural brasileiro, que reverencia a herança afro-brasileira nas ladeiras do Centro Histórico, unindo a arquitetura colonial preservada. Explore também as águas da Baía de Todos-os-Santos, que banham a histórica Ribeira, até a orla oceânica do Rio Vermelho e Itapuã.', 1200.00, 'Salvador_img.jpg', 1),
(2, 'Rio de Janeiro', 'Se aventure no lugar em que o mar e a montanha se encontram. Da vista monumental do Cristo Redentor às belas águas do Oceano Atlântico, bem como o histórico Pão de Açúcar.', 1500.00, 'Rio_img.jpg', 5),
(3, 'Amazonas', 'Explore o grandioso ecossistema amazônico. Uma experiência voltada para a consciência, permitindo o contato com a fauna, a flora e os saberes das incríveis comunidades locais que guardam os segredos da maior floresta tropical do planeta.', 1800.00, 'Amazonas_img.jpg', 0),
(4, 'Gramado', 'A sofisticada Serra Gaúcha em um destino planejado para o conforto. Sendo referência em hospitalidade, Gramado une o clima de montanha a uma infraestrutura de altíssimo padrão e gastronomia influenciada pelos imigrantes europeus.', 2000.00, 'Gramado_img.jpg', 4),
(5, 'Ouro Preto', 'Um encontro profundo com o barroco e a história do ciclo do ouro. Ouro Preto oferece imersão na arte de Aleijadinho e nos episódios que moldaram a pátria verde e amarela, cercada pelos grandes morros mineiros.', 1600.00, 'ouropreto_img.jpg', 7),
(6, 'Foz do Iguaçu', 'Testemunhe um dos maiores espetáculos naturais da Terra. Um destino que fascina pela enorme força das águas e a vasta diversidade da Mata Atlântica, é ideal para quem busca contemplação e experiências sensoriais marcantes.', 2500.00, 'fozdoiguacu_img.jpg', 12);



CREATE TABLE `pacote_categorias` (
  `pacote_id` int(11) NOT NULL,
  `categoria_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `pacote_categorias` (`pacote_id`, `categoria_id`) VALUES
(1, 1),
(1, 2),
(2, 1),
(2, 2),
(3, 3),
(4, 1),
(5, 1),
(6, 3);

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `senha` varchar(255) NOT NULL,
  `ehadmin` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `usuarios` (`id`, `nome`, `email`, `senha`, `ehadmin`) VALUES
(1, 'Administrador', 'admin@agencia.com', '$2y$12$5bjbO2i6mHZZuvoZPTJT1Ol719cV8Yfx5pvq88AIajD3n6afTJMqS', 1);

CREATE TABLE `usuario_pacotes` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `pacote_id` int(11) NOT NULL,
  `data_reserva` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE `categorias`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nome` (`nome`);

ALTER TABLE `pacotes`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `pacote_categorias`
  ADD PRIMARY KEY (`pacote_id`,`categoria_id`),
  ADD KEY `fk_categoria` (`categoria_id`);

ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

ALTER TABLE `usuario_pacotes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_up_usuario` (`usuario_id`),
  ADD KEY `fk_up_pacote` (`pacote_id`);

ALTER TABLE `categorias`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

ALTER TABLE `pacotes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `usuario_pacotes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `pacote_categorias`
  ADD CONSTRAINT `fk_categoria` FOREIGN KEY (`categoria_id`) REFERENCES `categorias` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_pacote` FOREIGN KEY (`pacote_id`) REFERENCES `pacotes` (`id`) ON DELETE CASCADE;

ALTER TABLE `usuario_pacotes`
  ADD CONSTRAINT `fk_up_pacote` FOREIGN KEY (`pacote_id`) REFERENCES `pacotes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_up_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
