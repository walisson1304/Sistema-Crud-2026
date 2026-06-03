-- Banco de dados para o CRUD de Produtos
-- Importe este arquivo no phpMyAdmin do XAMPP

CREATE DATABASE IF NOT EXISTS loja_estoque
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE loja_estoque;

CREATE TABLE IF NOT EXISTS produtos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(150) NOT NULL,
  descricao TEXT NOT NULL,
  categoria VARCHAR(100) NOT NULL,
  quantidade INT NOT NULL DEFAULT 0,
  preco DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  data_cadastro DATE NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dados de exemplo (opcional)
INSERT INTO produtos (nome, descricao, categoria, quantidade, preco, data_cadastro) VALUES
('Caderno 10 matérias', 'Caderno espiral 200 folhas', 'Papelaria', 50, 24.90, CURDATE()),
('Caneta esferográfica azul', 'Caixa com 50 unidades', 'Papelaria', 20, 39.90, CURDATE()),
('Mochila escolar', 'Mochila reforçada com 3 compartimentos', 'Acessórios', 15, 129.90, CURDATE());
