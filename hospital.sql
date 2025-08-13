-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 08-Jul-2025 às 13:31
-- Versão do servidor: 10.4.32-MariaDB
-- versão do PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `hospital`
--

-- --------------------------------------------------------

--
-- Estrutura da tabela `alertas`
--

CREATE TABLE `alertas` (
  `id` int(11) NOT NULL,
  `paciente_id` int(11) NOT NULL,
  `mensagem` text NOT NULL,
  `data_envio` datetime DEFAULT current_timestamp(),
  `lido` tinyint(1) DEFAULT 0,
  `atendido` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `alertas`
--

INSERT INTO `alertas` (`id`, `paciente_id`, `mensagem`, `data_envio`, `lido`, `atendido`) VALUES
(1, 1, 'Alerta enviado para o paciente: Ana Maria', '2025-06-21 15:37:07', 0, 1),
(2, 3, 'Alerta enviado para o paciente: Osmar Francisco Arélio', '2025-06-21 15:58:34', 0, 1),
(3, 2, 'Alerta enviado para o paciente: Carlos Alberto', '2025-06-21 15:58:36', 0, 1),
(4, 1, 'Alerta enviado para o paciente: Ana Maria', '2025-07-08 12:30:06', 0, 0),
(5, 1, 'Alerta enviado para o paciente: Ana Maria', '2025-07-08 12:30:09', 0, 1),
(6, 2, 'Alerta enviado para o paciente: Carlos Alberto', '2025-07-08 12:30:10', 0, 0);

-- --------------------------------------------------------

--
-- Estrutura da tabela `medicos`
--

CREATE TABLE `medicos` (
  `id` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `especialidade` varchar(100) NOT NULL,
  `telefone` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `medicos`
--

INSERT INTO `medicos` (`id`, `nome`, `especialidade`, `telefone`) VALUES
(1, 'Dr. João Silva', 'Cardiologista', '923456789'),
(3, 'Dr. Carlos Mendes', 'Ortopedista', '923123123'),
(4, 'Dra. Beatriz Rocha', 'Neurologista', '931112233'),
(5, 'Dr. Paulo Nascimento', 'Dermatologista', '938776655'),
(6, 'Dra. Luciana Gomes', 'Ginecologista', '924456789'),
(7, 'Dr. Henrique Lopes', 'Psiquiatra', '926667788'),
(8, 'Dra. Fátima Vieira', 'Endocrinologista', '922987654'),
(9, 'Dr. Marco Aurélio', 'Urologista', '939887766'),
(10, 'Dra. Juliana Matos', 'Oftalmologista', '934556677');

-- --------------------------------------------------------

--
-- Estrutura da tabela `pacientes`
--

CREATE TABLE `pacientes` (
  `id` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `idade` int(11) NOT NULL,
  `genero` enum('Masculino','Feminino','Outro') NOT NULL,
  `estado` varchar(100) NOT NULL,
  `data_internacao` date NOT NULL,
  `medico_responsavel` varchar(100) NOT NULL,
  `quarto` varchar(20) DEFAULT NULL,
  `observacoes` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `pacientes`
--

INSERT INTO `pacientes` (`id`, `nome`, `idade`, `genero`, `estado`, `data_internacao`, `medico_responsavel`, `quarto`, `observacoes`) VALUES
(1, 'Ana Maria', 60, 'Feminino', 'Estável', '2025-06-10', 'Dr. João Silva', '102-A', 'Sem observações críticas.'),
(2, 'Carlos Alberto', 45, 'Masculino', 'Crítico', '2025-06-09', 'Dra. Fernanda Lima', '203-B', 'Precisa de atenção constante.'),
(3, 'Osmar Francisco Arélio', 35, 'Masculino', 'Grave', '0000-00-00', '', NULL, NULL);

-- --------------------------------------------------------

--
-- Estrutura da tabela `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `usuario` varchar(100) NOT NULL,
  `senha` varchar(255) NOT NULL,
  `tipo` varchar(20) NOT NULL DEFAULT 'medico',
  `numero` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `usuarios`
--

INSERT INTO `usuarios` (`id`, `usuario`, `senha`, `tipo`, `numero`) VALUES
(1, 'admin', '$2y$10$ehhS5mw.2P6928PdV6z5jeeTF974i.3xu4dAp0FZ3S3hOjMt5xmUy', 'medico', '942602945'),
(2, 'admin', '$2y$10$ehhS5mw.2P6928PdV6z5jeeTF974i.3xu4dAp0FZ3S3hOjMt5xmUy', 'admin', '934171694'),
(3, 'Lucas Simão', '$2y$10$ehhS5mw.2P6928PdV6z5jeeTF974i.3xu4dAp0FZ3S3hOjMt5xmUy', 'enfermeiro', '956447474');

--
-- Índices para tabelas despejadas
--

--
-- Índices para tabela `alertas`
--
ALTER TABLE `alertas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `paciente_id` (`paciente_id`);

--
-- Índices para tabela `medicos`
--
ALTER TABLE `medicos`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `pacientes`
--
ALTER TABLE `pacientes`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `alertas`
--
ALTER TABLE `alertas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de tabela `medicos`
--
ALTER TABLE `medicos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT de tabela `pacientes`
--
ALTER TABLE `pacientes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de tabela `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Restrições para despejos de tabelas
--

--
-- Limitadores para a tabela `alertas`
--
ALTER TABLE `alertas`
  ADD CONSTRAINT `alertas_ibfk_1` FOREIGN KEY (`paciente_id`) REFERENCES `pacientes` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
