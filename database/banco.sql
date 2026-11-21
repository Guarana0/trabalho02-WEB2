CREATE DATABASE IF NOT EXISTS agencia_viagens CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE agencia_viagens;

DROP TABLE IF EXISTS usuario_pacotes;
DROP TABLE IF EXISTS pacote_categorias;
DROP TABLE IF EXISTS usuarios;
DROP TABLE IF EXISTS pacotes;
DROP TABLE IF EXISTS categorias;

CREATE TABLE usuarios (
    id INT NOT NULL AUTO_INCREMENT,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    ehadmin TINYINT(1) NOT NULL DEFAULT 0,
    PRIMARY KEY (id)
);

CREATE TABLE pacotes (
    id INT NOT NULL AUTO_INCREMENT,
    nome VARCHAR(100) NOT NULL,
    descricao TEXT NOT NULL,
    valor DECIMAL(10,2) NOT NULL,
    imagem VARCHAR(255) NOT NULL,
    disponivel INT NOT NULL DEFAULT 0,
    PRIMARY KEY (id)
);

CREATE TABLE categorias (
    id INT NOT NULL AUTO_INCREMENT,
    nome VARCHAR(50) NOT NULL UNIQUE,
    PRIMARY KEY (id)
);

CREATE TABLE pacote_categorias (
    pacote_id INT NOT NULL,
    categoria_id INT NOT NULL,
    PRIMARY KEY (pacote_id, categoria_id),
    FOREIGN KEY (pacote_id) REFERENCES pacotes(id) ON DELETE CASCADE,
    FOREIGN KEY (categoria_id) REFERENCES categorias(id) ON DELETE CASCADE
);

CREATE TABLE usuario_pacotes (
    id INT NOT NULL AUTO_INCREMENT,
    usuario_id INT NOT NULL,
    pacote_id INT NOT NULL,
    quantidade INT NOT NULL,
    data_inicio DATE NOT NULL,
    data_fim DATE NOT NULL,
    observacoes TEXT,
    status VARCHAR(20) NOT NULL DEFAULT 'ativa',
    data_reserva DATETIME DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    FOREIGN KEY (pacote_id) REFERENCES pacotes(id) ON DELETE CASCADE
);

INSERT INTO usuarios (nome, email, senha, ehadmin) VALUES
('Administrador', 'admin@agencia.com', '$2y$12$5bjbO2i6mHZZuvoZPTJT1Ol719cV8Yfx5pvq88AIajD3n6afTJMqS', 1),
('Ana Cliente', 'ana@agencia.com', '$2y$12$U2XKB.FukJFQWOJIoyaOjeBbY9MkR/PVyVKHkezuZFQzzTwL29LCK', 0),
('João Cliente', 'joao@agencia.com', '$2y$12$U2XKB.FukJFQWOJIoyaOjeBbY9MkR/PVyVKHkezuZFQzzTwL29LCK', 0);

INSERT INTO categorias (nome) VALUES ('cidade'), ('praia'), ('natureza');

INSERT INTO pacotes (nome, descricao, valor, imagem, disponivel) VALUES
('Salvador', 'Conheça o Centro Histórico, a Baía de Todos-os-Santos e as belas praias da capital baiana.', 1200.00, 'Salvador_img.jpg', 10),
('Rio de Janeiro', 'Visite o Cristo Redentor, o Pão de Açúcar e curta as praias do Rio de Janeiro.', 1500.00, 'Rio_img.jpg', 5),
('Amazonas', 'Explore a Floresta Amazônica, seus rios e a cultura das comunidades locais.', 1800.00, 'Amazonas_img.jpg', 8),
('Gramado', 'Aproveite o clima de montanha, gastronomia e atrações da Serra Gaúcha.', 2000.00, 'Gramado_img.jpg', 4),
('Ouro Preto', 'Descubra a arte barroca e a história da cidade histórica de Minas Gerais.', 1600.00, 'ouropreto_img.jpg', 7),
('Foz do Iguaçu', 'Contemple as Cataratas e descubra a natureza da região da tríplice fronteira.', 2500.00, 'fozdoiguacu_img.jpg', 12);

INSERT INTO pacote_categorias (pacote_id, categoria_id) VALUES
(1, 1), (1, 2), (2, 1), (2, 2), (3, 3), (4, 1), (5, 1), (6, 3);
