-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Tempo de geração: 10-Jul-2025 às 03:03
-- Versão do servidor: 5.7.40
-- versão do PHP: 8.0.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `geomaps`
--

-- --------------------------------------------------------

--
-- Estrutura da tabela `admin`
--

DROP TABLE IF EXISTS `admin`;
CREATE TABLE IF NOT EXISTS `admin` (
  `id_admin` int(11) NOT NULL AUTO_INCREMENT,
  `nome` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `cpf` varchar(15) NOT NULL,
  `senha` varchar(255) NOT NULL,
  PRIMARY KEY (`id_admin`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Estrutura da tabela `alternativa_quiz`
--

DROP TABLE IF EXISTS `alternativa_quiz`;
CREATE TABLE IF NOT EXISTS `alternativa_quiz` (
  `id_alternativa` int(11) NOT NULL AUTO_INCREMENT,
  `id_pergunta` int(11) NOT NULL,
  `id_pais` int(11) NOT NULL,
  `texto` varchar(255) NOT NULL,
  `correta` tinyint(1) NOT NULL,
  PRIMARY KEY (`id_alternativa`),
  KEY `fk_alternativa_pergunta` (`id_pergunta`),
  KEY `fk_alternativa_pais` (`id_pais`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Estrutura da tabela `categoria`
--

DROP TABLE IF EXISTS `categoria`;
CREATE TABLE IF NOT EXISTS `categoria` (
  `id_categoria` int(11) NOT NULL AUTO_INCREMENT,
  `nome` varchar(100) NOT NULL,
  PRIMARY KEY (`id_categoria`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Estrutura da tabela `dado_pais`
--

DROP TABLE IF EXISTS `dado_pais`;
CREATE TABLE IF NOT EXISTS `dado_pais` (
  `id_dado` int(11) NOT NULL AUTO_INCREMENT,
  `id_pais` int(11) NOT NULL,
  `id_categoria` int(11) NOT NULL,
  `valor` varchar(255) NOT NULL,
  PRIMARY KEY (`id_dado`),
  KEY `fk_dadopais_pais` (`id_pais`),
  KEY `fk_dadopais_categoria` (`id_categoria`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Estrutura da tabela `pais`
--

DROP TABLE IF EXISTS `pais`;
CREATE TABLE IF NOT EXISTS `pais` (
  `id_pais` int(11) NOT NULL AUTO_INCREMENT,
  `nome` varchar(11) NOT NULL,
  `sigla` varchar(4) NOT NULL,
  PRIMARY KEY (`id_pais`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Estrutura da tabela `pergunta_quiz`
--

DROP TABLE IF EXISTS `pergunta_quiz`;
CREATE TABLE IF NOT EXISTS `pergunta_quiz` (
  `id_pergunta` int(11) NOT NULL AUTO_INCREMENT,
  `texto` varchar(255) NOT NULL,
  `id_categoria` int(11) NOT NULL,
  `id_pais_resposta_correta` int(11) NOT NULL,
  PRIMARY KEY (`id_pergunta`),
  KEY `id_categoria` (`id_categoria`),
  KEY `fk_pergunta_pais_resposta` (`id_pais_resposta_correta`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Estrutura da tabela `professor`
--

DROP TABLE IF EXISTS `professor`;
CREATE TABLE IF NOT EXISTS `professor` (
  `id_professor` int(11) NOT NULL AUTO_INCREMENT,
  `nome` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `senha` varchar(255) NOT NULL,
  `aprovado` tinyint(1) NOT NULL,
  `cpf` varchar(15) NOT NULL,
  `id_admin_aprovador` int(11) NOT NULL,
  `data_aprovacao` date NOT NULL,
  PRIMARY KEY (`id_professor`),
  KEY `fk_professor_admin` (`id_admin_aprovador`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

DROP TABLE IF EXISTS `quiz`;
CREATE TABLE quiz (
  id INT AUTO_INCREMENT PRIMARY KEY,
  pergunta VARCHAR(255) NOT NULL,
  opcao1 VARCHAR(255) NOT NULL,
  opcao2 VARCHAR(255) NOT NULL,
  opcao3 VARCHAR(255) NOT NULL,
  correta VARCHAR(225) NOT NULL
)ENGINE=InnoDB DEFAULT CHARSET=latin1;
--
-- Restrições para despejos de tabelas
--

--
-- Limitadores para a tabela `alternativa_quiz`
--
ALTER TABLE `alternativa_quiz`
  ADD CONSTRAINT `fk_alternativa_pais` FOREIGN KEY (`id_pais`) REFERENCES `pais` (`id_pais`),
  ADD CONSTRAINT `fk_alternativa_pergunta` FOREIGN KEY (`id_pergunta`) REFERENCES `pergunta_quiz` (`id_pergunta`);

--
-- Limitadores para a tabela `dado_pais`
--
ALTER TABLE `dado_pais`
  ADD CONSTRAINT `fk_dadopais_categoria` FOREIGN KEY (`id_categoria`) REFERENCES `categoria` (`id_categoria`),
  ADD CONSTRAINT `fk_dadopais_pais` FOREIGN KEY (`id_pais`) REFERENCES `pais` (`id_pais`);

--
-- Limitadores para a tabela `pergunta_quiz`
--
ALTER TABLE `pergunta_quiz`
  ADD CONSTRAINT `fk_pergunta_pais_resposta` FOREIGN KEY (`id_pais_resposta_correta`) REFERENCES `pais` (`id_pais`),
  ADD CONSTRAINT `pergunta_quiz_ibfk_1` FOREIGN KEY (`id_categoria`) REFERENCES `categoria` (`id_categoria`);

--
-- Limitadores para a tabela `professor`
--
ALTER TABLE `professor`
  ADD CONSTRAINT `fk_professor_admin` FOREIGN KEY (`id_admin_aprovador`) REFERENCES `admin` (`id_admin`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
